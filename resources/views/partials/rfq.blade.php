<div class="g2" data-rfq data-clear="{{ session('inquiry_ok') ? '1' : '0' }}">
  <div class="rfq-sheet">
    <div class="rfq-sheet__head">
      <strong>{{ __('site.rfq.list') }}</strong>
      <span class="muted t-sm" data-rfq-summary aria-live="polite">{{ __('site.rfq.none') }}</span>
    </div>
    <div data-rfq-rows></div>
    <div class="rfq-empty" data-rfq-empty>{{ __('site.rfq.empty') }}</div>
  </div>

  <form method="post" action="{{ lroute('inquiry.store') }}" class="form" data-rfq-form>
    @csrf
    <input type="hidden" name="items" value="{{ old('items') }}" data-rfq-input>
    <div class="hp-field" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    @if ($errors->any())<div class="alert alert--err" role="alert">{{ __('site.rfq.fail') }}</div>@endif
    <div class="g2">
      <label class="field">{{ __('site.rfq.name') }}
        <input type="text" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" @error('name') aria-invalid="true" @enderror>
        @error('name')<span class="err">{{ $message }}</span>@enderror
      </label>
      <label class="field">{{ __('site.rfq.company') }}
        <input type="text" name="company" value="{{ old('company') }}" required maxlength="160" autocomplete="organization" @error('company') aria-invalid="true" @enderror>
        @error('company')<span class="err">{{ $message }}</span>@enderror
      </label>
      <label class="field">{{ __('site.rfq.email') }}
        <input type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" @error('email') aria-invalid="true" @enderror>
        @error('email')<span class="err">{{ $message }}</span>@enderror
      </label>
      <label class="field">{{ __('site.rfq.phone') }}
        <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="40" autocomplete="tel" inputmode="tel" @error('phone') aria-invalid="true" @enderror>
        @error('phone')<span class="err">{{ $message }}</span>@enderror
      </label>
    </div>
    <label class="field">{{ __('site.rfq.notes') }}
      <textarea name="notes" rows="4" maxlength="3000" @error('notes') aria-invalid="true" @enderror>{{ old('notes') }}</textarea>
      @error('notes')<span class="err">{{ $message }}</span>@enderror
    </label>
    @error('items')<span class="err err--block">{{ $message }}</span>@enderror
    <button type="submit" class="btn btn--block" data-rfq-submit>{{ __('site.rfq.send') }}</button>
    <div class="links">
      @if ($wa = wa_href(__('site.rfq.wa_hello')))<a class="ul" href="{{ $wa }}" rel="noopener" target="_blank">{{ __('site.rfq.whatsapp') }}</a>@endif
      @if (is_file(public_path('company-profile.pdf')))<a class="ul ul--quiet" href="{{ asset('company-profile.pdf') }}">{{ __('site.rfq.profile') }}</a>@endif
    </div>
  </form>
</div>
