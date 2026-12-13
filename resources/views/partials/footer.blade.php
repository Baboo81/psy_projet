<footer class="site-footer py-5" id="contact">

    <div class="container">

        <div class="row g-5">

            {{-- Colonne 1 : Adresse --}}
            <div class="col-12 col-md-6 col-lg-4">

                <h2 class="footer-title">Adresse</h2>

                <address class="footer-text">
                    Rue Jenatzy 14, Schaerbeek
                </address>

                {{-- Carte Leaflet --}}
                <div id="footer-map"></div>

            </div>

            {{-- Colonne 2 : Consultation --}}
            <div class="col-12 col-md-6 col-lg-4">

                <h2 class="footer-title">Consultation</h2>

                <div class="footer-text">

                    <p>En visio ou à domicile</p>

                    <p>
                        Du lundi au vendredi<br>
                        de 9h à 17h
                    </p>

                </div>

            </div>

            {{-- Colonne 3 : Contact --}}
            <div class="col-12 col-md-6 col-lg-4">

                <h2 class="footer-title">Pour me contacter</h2>

                <div class="footer-text">

                    <p>
                        <a href="tel:+32484836573">
                            0484 83 65 73
                        </a>
                    </p>

                    <p>Par email en cliquant ci-dessous</p>

                    <div class="footer-action mt-4">
                        <x-button href="#">
                            Prendre contact
                        </x-button>
                    </div>

                </div>

            </div>

        </div>

        {{-- Copyright --}}
        <div class="footer-bottom text-center mt-5 pt-4">

            <p class="mb-0">
                &copy;
                <a href="https://kenko-web.be">
                    Kenko-web
                </a>
                - {{ date('Y') }}
            </p>

        </div>

    </div>

</footer>
