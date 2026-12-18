<x-layouts.guest
    :meta-title="__('front.privacy') . ' | Gemelli Car Garage'"
    meta-robots="noindex, follow"
>
    <section class="page-hero" style="background-image: url('{{ asset('assets/front/gemelli-garage/images/background/4.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 36vh; padding: 145px 0 60px 0; position: relative;">
        <div class="sw-overlay"></div>
        <div class="container relative z-3">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="text-uppercase">{{ __('front.privacy') }}</h1>
                    <div class="spacer-20"></div>
                    <div class="subtitle">{{ config('app.name') }}</div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="p-40 bg-dark-2 rounded-1 text-light">
                        {!! __('front.privacy_content') !!}

                        <div class="spacer-30"></div>
                        <a href="{{ route('home') }}" class="btn-main fx-slide"><span><i class="fa fa-arrow-left me-2"></i> {{ __('front.home') }}</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.guest>
