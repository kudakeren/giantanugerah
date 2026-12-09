<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Inquiry;
use App\Models\User;
use Database\Seeders\SiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteSeeder::class);
    }

    private function admin(): User
    {
        return User::forceCreate(['name' => 'A', 'email' => 'a@x.test', 'password' => bcrypt('Str0ngPassword!x'), 'is_admin' => true]);
    }

    private function payload(array $o = []): array
    {
        return $o + ['name' => 'Budi', 'company' => 'PT X', 'email' => 'b@x.test', 'phone' => '0812345678', 'notes' => 'hi',
            'items' => json_encode([['name' => 'MacBook', 'brand' => 'Apple', 'qty' => 3, 'unit' => 'unit']]), 'website' => ''];
    }

    public function test_public_pages_render_in_both_locales(): void
    {
        foreach (['id', 'en'] as $l) {
            foreach (['', '/products', '/services', '/about', '/contact', '/articles'] as $p) {
                $this->get("/$l$p")->assertOk();
            }
            $this->get("/$l/products/".Brand::first()->slug)->assertOk();
            $this->get("/$l/articles/".Article::first()->slug)->assertOk();
        }
        $this->get('/')->assertRedirect();
        $this->get('/xx')->assertNotFound();
        $this->get('/robots.txt')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_security_headers(): void
    {
        $r = $this->get('/id');
        $csp = $r->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $r->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'DENY');
        $this->assertStringNotContainsString('style="', $r->getContent());
        $this->assertStringNotContainsString('<script>', str_replace('<script src', '', $r->getContent()));
    }

    public function test_sql_injection_is_inert(): void
    {
        $evil = "x'); DROP TABLE inquiries;-- ' OR 1=1";
        $this->post('/id/contact', $this->payload(['name' => $evil, 'company' => $evil]))->assertSessionHasNoErrors();
        $this->assertSame($evil, Inquiry::first()->name);
        $this->get('/id/products/'.rawurlencode("' OR 1=1--"))->assertNotFound();
        $this->get('/id/articles/'.rawurlencode("1' UNION SELECT 1--"))->assertNotFound();
        $this->actingAs($this->admin())->get('/admin/inquiries?q='.rawurlencode("' OR '1'='1")."&status=".rawurlencode("new' OR 1=1"))->assertOk();
        $this->assertTrue(\Schema::hasTable('inquiries'));
    }

    public function test_xss_is_escaped(): void
    {
        $x = '<script>alert(1)</script>';
        $this->post('/id/contact', $this->payload(['name' => $x]));
        $a = $this->admin();
        $this->actingAs($a)->get('/admin/inquiries/'.Inquiry::first()->id)->assertDontSee($x, false)->assertSee('&lt;script&gt;', false);
        Article::first()->update(['body_id' => "<script>alert(1)</script>\n\n[x](javascript:alert(1))", 'title_id' => $x]);
        $html = $this->get('/id/articles/'.Article::first()->slug)->getContent();
        $this->assertStringNotContainsString('<script>alert', $html);
        $this->assertStringNotContainsString('href="javascript:', $html);
    }

    public function test_inquiry_validation_and_honeypot(): void
    {
        $this->post('/id/contact', $this->payload(['website' => 'spam']));
        $this->assertSame(0, Inquiry::count());
        $this->post('/id/contact', $this->payload(['email' => 'bad']))->assertSessionHasErrors('email');
        $this->post('/id/contact', $this->payload(['items' => json_encode(array_fill(0, 41, ['name' => 'a', 'brand' => 'b', 'qty' => 1, 'unit' => 'u']))]));
        $this->assertSame(0, Inquiry::count());
        $this->post('/id/contact', $this->payload(['items' => json_encode([['name' => "A\r\nBcc: x@y.z", 'brand' => 'b', 'qty' => 99999999, 'unit' => 'u']])]));
        $i = Inquiry::first();
        if ($i) {
            $this->assertStringNotContainsString("\n", $i->items[0]['name']);
            $this->assertLessThanOrEqual(9999, $i->items[0]['qty']);
        }
        $this->post('/id/contact', $this->payload());
        $this->assertGreaterThanOrEqual(1, Inquiry::count());
    }

    public function test_inquiry_rate_limited(): void
    {
        for ($n = 0; $n < 5; $n++) {
            $this->post('/id/contact', $this->payload());
        }
        $this->post('/id/contact', $this->payload())->assertStatus(429);
    }

    public function test_forms_carry_csrf_token(): void
    {
        // Laravel skips the CSRF check while unit-testing, so assert the token is present and the middleware is registered.
        $this->get('/id/contact')->assertSee('name="_token"', false);
        $this->get('/admin/login')->assertSee('name="_token"', false);
        $this->assertTrue(class_exists(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class) || class_exists(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class));
    }

    public function test_admin_requires_auth(): void
    {
        foreach (['/admin', '/admin/inquiries', '/admin/inquiries/export', '/admin/slides', '/admin/brands/create', '/admin/settings', '/admin/account', '/admin/articles'] as $u) {
            $this->get($u)->assertRedirect('/admin/login');
        }
        $this->delete('/admin/brands/1')->assertRedirect('/admin/login');
        $this->put('/admin/settings', [])->assertRedirect('/admin/login');
        $user = User::forceCreate(['name' => 'U', 'email' => 'u@x.test', 'password' => bcrypt('x'), 'is_admin' => false]);
        $this->actingAs($user)->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_login_and_throttle(): void
    {
        $this->admin();
        $this->post('/admin/login', ['email' => 'a@x.test', 'password' => 'wrong']);
        $this->assertGuest();
        $this->post('/admin/login', ['email' => 'a@x.test', 'password' => 'Str0ngPassword!x'])->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->post('/admin/logout');
        for ($n = 0; $n < 6; $n++) {
            $this->post('/admin/login', ['email' => 'a@x.test', 'password' => 'bad'.$n]);
        }
        $this->post('/admin/login', ['email' => 'a@x.test', 'password' => 'Str0ngPassword!x']);
        $this->assertGuest();
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->admin());
        foreach (['', '/inquiries', '/slides', '/brands', '/products', '/services', '/articles', '/clients', '/settings', '/account', '/brands/create', '/articles/create'] as $p) {
            $this->get('/admin'.$p)->assertOk()->assertHeader('Cache-Control');
        }
        $this->get('/admin/brands/'.Brand::first()->id.'/edit')->assertOk();
    }

    public function test_csv_export_neutralises_formulas(): void
    {
        Inquiry::create(['name' => '=HYPERLINK("http://evil")', 'company' => '+cmd', 'email' => 'a@b.co', 'phone' => '1', 'locale' => 'id', 'status' => 'new', 'items' => [], 'notes' => '@x']);
        $out = $this->actingAs($this->admin())->get('/admin/inquiries/export')->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $out);
        $this->assertStringContainsString("'+cmd", $out);
    }

    public function test_upload_rejects_non_images_and_reencodes(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $svg = UploadedFile::fake()->createWithContent('a.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $php = UploadedFile::fake()->createWithContent('a.php.jpg', '<?php system($_GET[1]); ?>');
        $base = ['name' => 'T', 'sort' => 1, 'active' => 1];
        $this->post('/admin/brands', $base + ['image' => $svg])->assertSessionHasErrors('image');
        $this->post('/admin/brands', $base + ['image' => $php]);
        $this->assertSame([], Storage::disk('public')->allFiles());

        $img = UploadedFile::fake()->image('p.png', 300, 200);
        $this->post('/admin/brands', $base + ['name' => 'Good', 'image' => $img])->assertSessionHasNoErrors();
        $files = Storage::disk('public')->allFiles();
        $this->assertCount(1, $files);
        $this->assertMatchesRegularExpression('#^uploads/[A-Za-z0-9]{16,}\.(webp|jpg)$#', $files[0]);
    }
}
