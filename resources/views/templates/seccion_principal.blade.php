<div class="row ne-section">
    <div class="col-md-6 ne-section__intro">
        <div class="w-100">
            <div class="mainSection__left d-flex flex-column align-items-center align-items-lg-start justify-content-center">
                <div class="ne-section__eyebrow">
                    <i class="fa-solid fa-solar-panel"></i>
                    NexaEnergi
                </div>
                <h1 class="mainSection__header ne-section__title mx-1">
                    {{ $titulo ?? '' }}
                </h1>
                <p class="paragraph text-center text-lg-start mx-1 mx-md-0">
                    {{ $subtitulo ?? '' }}
                </p>
                <div class="d-flex flex-row justify-content-center justify-content-lg-start mt-1 w-100">
                    <div class="mainSection__gradient"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 d-flex">
        <div class="ne-section__panel">
            {{ $slot }}
        </div>
    </div>
</div>
