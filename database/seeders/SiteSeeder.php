<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slide;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::DEFAULTS as $k => $v) {
            Setting::query()->firstOrCreate(['key' => $k], ['value' => $v]);
        }

        $slides = [
            ['Perangkat dan layanan IT untuk kantor Anda, dari satu mitra.', 'IT equipment and services for your office, from one partner.',
                'Apple, NEC, Toshiba, Belden, dan MikroTik, lengkap dengan instalasi dan dukungan. Melayani perusahaan dan instansi pemerintah selama lebih dari 10 tahun.',
                'Apple, NEC, Toshiba, Belden and MikroTik, with installation and support included. Serving companies and government agencies for more than 10 years.',
                'Minta penawaran', 'Request a quote', '/contact', 'Foto: teknisi memasang rak jaringan di kantor klien'],
            ['Laptop dan tablet Apple untuk seluruh karyawan.', 'Apple laptops and tablets for your whole team.',
                'MacBook, iMac, iPad, dan iPhone dalam satu pengadaan, dikirim dan disiapkan sampai siap dipakai.',
                'MacBook, iMac, iPad and iPhone in one procurement, delivered and set up until ready to use.',
                'Lihat produk Apple', 'See Apple products', '/products/apple', 'Foto: MacBook dan iPad di meja kerja kantor'],
            ['Jaringan kantor yang rapi, dari kabel sampai router.', 'A tidy office network, from cabling to routers.',
                'Kabel Belden dan perangkat MikroTik, dipasang dan dikonfigurasi teknisi kami di gedung Anda.',
                'Belden cabling and MikroTik devices, installed and configured by our technicians in your building.',
                'Lihat produk jaringan', 'See network products', '/products/belden', 'Foto: rak server dengan kabel tertata'],
            ['Urusan IT harian, biar kami yang pegang.', 'Day-to-day IT, handled by us.',
                'Managed Services dengan kontrak bulanan: helpdesk, monitoring jaringan, dan maintenance berkala.',
                'Managed Services on a monthly contract: helpdesk, network monitoring and regular maintenance.',
                'Pelajari Managed Services', 'Explore Managed Services', '/services', 'Foto: tim helpdesk membantu karyawan'],
        ];
        foreach ($slides as $i => [$ti, $te, $xi, $xe, $ci, $ce, $url, $cap]) {
            Slide::query()->firstOrCreate(['title_id' => $ti], [
                'title_en' => $te, 'text_id' => $xi, 'text_en' => $xe, 'cta_id' => $ci, 'cta_en' => $ce,
                'cta_url' => $url, 'caption' => $cap, 'sort' => $i + 1, 'active' => true,
            ]);
        }

        $brands = [
            ['apple', 'Apple', 'Laptop, iMac, iPad, iPhone', 'Laptop, iMac, iPad, iPhone',
                'Perangkat Apple untuk karyawan, dari laptop kerja sampai tablet untuk tim lapangan.',
                'Apple devices for your staff, from work laptops to tablets for field teams.', [
                    ['MacBook Air dan MacBook Pro', 'MacBook Air and MacBook Pro', 'Laptop kerja harian sampai kebutuhan kreatif dan teknis.', 'Everyday work laptops through to creative and technical workloads.'],
                    ['iMac dan Mac mini', 'iMac and Mac mini', 'Komputer meja untuk resepsionis, desain, dan ruang kerja bersama.', 'Desktop computers for reception, design and shared workspaces.'],
                    ['iPad untuk presentasi dan lapangan', 'iPad for presentations and field work', 'Tablet untuk tim sales, survei, dan presentasi.', 'Tablets for sales, surveys and presentations.'],
                    ['iPhone untuk perusahaan', 'iPhone for business', 'Ponsel kerja untuk manajemen dan tim lapangan.', 'Work phones for management and field teams.'],
                    ['Aksesori', 'Accessories', 'Adaptor, casing, keyboard, dan perlengkapan pendukung.', 'Adapters, cases, keyboards and supporting gear.'],
                ]],
            ['nec', 'NEC', 'Proyektor, display, telepon kantor', 'Projectors, displays, office telephony',
                'Proyektor, display, dan perangkat komunikasi untuk ruang rapat, kelas, dan auditorium.',
                'Projectors, displays and communication devices for meeting rooms, classrooms and auditoriums.', [
                    ['Proyektor ruang rapat dan auditorium', 'Meeting room and auditorium projectors', 'Pilihan kecerahan dan resolusi sesuai ukuran ruangan.', 'Brightness and resolution options matched to room size.'],
                    ['Display komersial dan video wall', 'Commercial displays and video walls', 'Layar untuk lobi, ruang kontrol, dan ruang rapat.', 'Screens for lobbies, control rooms and meeting rooms.'],
                    ['Sistem telepon kantor', 'Office telephone systems', 'Perangkat komunikasi suara untuk kantor pusat dan cabang.', 'Voice communication devices for head office and branches.'],
                ]],
            ['toshiba', 'Toshiba', 'Printer multifungsi, penyimpanan', 'Multifunction printers, storage',
                'Printer dan media penyimpanan untuk kebutuhan administrasi kantor.',
                'Printers and storage media for everyday office administration.', [
                    ['Printer multifungsi dan mesin fotokopi', 'Multifunction printers and copiers', 'Cetak, salin, dan pindai untuk kantor dengan volume dokumen tinggi.', 'Print, copy and scan for offices with heavy document volume.'],
                    ['Hard disk internal dan eksternal', 'Internal and external hard drives', 'Penyimpanan untuk arsip dan cadangan data.', 'Storage for archives and data backups.'],
                    ['Toner dan perlengkapan cetak', 'Toner and print supplies', 'Pasokan rutin supaya printer tidak berhenti.', 'Regular supply so printing never stops.'],
                ]],
            ['belden', 'Belden', 'Kabel UTP, fiber, rak', 'UTP and fiber cabling, racks',
                'Kabel dan perlengkapan jaringan untuk gedung kantor, kampus, dan pabrik.',
                'Cabling and network accessories for office buildings, campuses and factories.', [
                    ['Kabel UTP Cat6 dan Cat6A', 'Cat6 and Cat6A UTP cable', 'Kabel tembaga untuk jaringan kantor, tersedia per roll.', 'Copper cabling for office networks, supplied by the roll.'],
                    ['Kabel fiber optik', 'Fiber optic cable', 'Untuk jarak jauh antar gedung dan backbone jaringan.', 'For long runs between buildings and network backbones.'],
                    ['Patch panel, konektor, dan rak', 'Patch panels, connectors and racks', 'Perlengkapan terminasi supaya ruang server rapi.', 'Termination gear that keeps the server room tidy.'],
                ]],
            ['mikrotik', 'MikroTik', 'Router, switch, access point', 'Routers, switches, access points',
                'Perangkat jaringan untuk kantor cabang sampai ruang server.',
                'Network devices from branch offices to the server room.', [
                    ['Router dan cloud core router', 'Routers and cloud core routers', 'Routing dan firewall untuk kantor kecil sampai backbone.', 'Routing and firewalling from small offices to backbones.'],
                    ['Switch', 'Switches', 'Switch akses dan agregasi untuk jaringan kantor.', 'Access and aggregation switches for office networks.'],
                    ['Access point dan wireless outdoor', 'Access points and outdoor wireless', 'Cakupan Wi-Fi dalam ruangan dan antar bangunan.', 'Wi-Fi coverage indoors and between buildings.'],
                ]],
        ];
        foreach ($brands as $i => [$slug, $name, $ci, $ce, $ii, $ie, $products]) {
            $brand = Brand::query()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'category_id' => $ci, 'category_en' => $ce, 'intro_id' => $ii, 'intro_en' => $ie, 'sort' => $i + 1, 'active' => true,
            ]);
            foreach ($products as $j => [$ni, $ne, $si, $se]) {
                Product::query()->firstOrCreate(['brand_id' => $brand->id, 'name_id' => $ni], [
                    'name_en' => $ne, 'summary_id' => $si, 'summary_en' => $se, 'sort' => $j + 1, 'active' => true,
                ]);
            }
        }

        $services = [
            ['Helpdesk', 'Helpdesk', 'Karyawan menghubungi satu nomor untuk semua kendala perangkat.', 'Staff call one number for every device problem.'],
            ['Monitoring jaringan', 'Network monitoring', 'Router dan switch dipantau, gangguan ditangani lebih awal.', 'Routers and switches are watched so faults are handled early.'],
            ['Kabel terstruktur', 'Structured cabling', 'Pemasangan dan perapian kabel jaringan di gedung Anda.', 'Installation and tidying of network cabling in your building.'],
            ['Maintenance berkala', 'Regular maintenance', 'Pengecekan rutin, perbaikan, dan pengurusan garansi.', 'Routine checks, repairs and warranty handling.'],
            ['Siklus hidup perangkat', 'Device lifecycle', 'Dari pembelian, pencatatan aset, sampai penggantian.', 'From purchase and asset records through to replacement.'],
        ];
        foreach ($services as $i => [$ti, $te, $xi, $xe]) {
            Service::query()->firstOrCreate(['title_id' => $ti], ['title_en' => $te, 'text_id' => $xi, 'text_en' => $xe, 'sort' => $i + 1, 'active' => true]);
        }

        foreach (require __DIR__.'/data/articles.php' as $i => $a) {
            Article::query()->firstOrCreate(['slug' => $a['slug']], $a + ['published_at' => now()->subDays(5 + $i * 9), 'active' => true]);
        }
    }
}
