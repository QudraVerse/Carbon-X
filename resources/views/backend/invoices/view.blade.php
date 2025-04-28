<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="/favicon/favicon.svg">
    <link rel="icon" type="image/png" href="/favicon/favicon.png">
    <title>Carbon Dashboard | Invoices</title>

    @vite(['resources/css/app.css', 'resources/scss/style.scss', 'resources/js/app.js', 'resources/js/swiper.js'])

    {{-- Swiper JS --}}
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    
<!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="/build/assets/style-C6YLlj4G.css">
    <script src="/build/assets/app-BXbflWup.js"></script> -->
</head>

<body class="invoice">

    {{-- Invoice Head --}}
    <header class="invoice__header">
        
        <div class="invoice__header-top">
            <div class="invoice__header-top-logo">
                <img src="/logos/invoice_logo.png" alt="company-logo">
            </div>
            <div class="invoice__header-top-id">
                Facture N°: F24-0013
            </div>
        </div>

        <div class="invoice__header-middle">
            <div class="invoice__header-middle-company">
                <ul class="invoice__header-middle-company-list">
                    <li class="invoice__header-middle-company-list-item"><span> BlueBooks Solutions</span></li>
                    <li class="invoice__header-middle-company-list-item"><span>91 Rue Ben Radi Slaoui ETG 3 Appt 20 Belvedere - Casablanca</span></li>
                    <li class="invoice__header-middle-company-list-item"><span>20300</span> </li>
                    <li class="invoice__header-middle-company-list-item"><span>+212 663-524627</span> </li>
                    <li class="invoice__header-middle-company-list-item"><span>contact@bluebooks.ma</span> </li>
                </ul>
            </div>
            <div class="invoice__header-middle-client">
                <ul class="invoice__header-middle-client-list">
                    <li class="invoice__header-middle-client-list-item">Client: <span>GREEN STORAGE COMPANY</span> </li>
                    <li class="invoice__header-middle-client-list-item">Address: <span>12 Rue Saria Ben Zounaim ETG 3, Appt N3 Palmier</span> </li>
                    <br/>
                    <li class="invoice__header-middle-client-list-item">ICE: <span>003370943000027</span></li>
                </ul>
            </div>
        </div>
        
        <div class="invoice__header-bottom">
            <p>Date: <span>11 / 06 / 2024</span></p>
        </div>
        </header>

    <section class="invoice__body">
        <div class="invoice__body-header">
            <h2>Designation</h2>
            <h2>Prix</h2>
        </div>

        {{-- Invoice Element  --}}
        <div class="invoice__body-element">
            <div class="invoice__body-element-title">
                <h3>1. Achat des Noms de Domaines</h3>
                <h3>616.48 DH</h3>
            </div>
            <ul class="invoice__body-element-list">
                <li>Enregistrement de domaine - savecold.ma <span>1 an <br> (11/06/2024) -> (11/06/2025)</span></li>
                <li>Enregistrement de domaine - agriandlive.com <span>1 an <br>(11/06/2024) -> (11/06/2025)</span></li>
                <li>Enregistrement de domaine - eatandlivegroup.com <span>1 an <br>(11/06/2024) -> (11/06/2025)</span></li>
                <li>Enregistrement de domaine - storandman.com <span>1 an <br>(11/06/2024) -> (11/06/2025)</span></li>
            </ul>
        </div>
{{--         
        <div class="invoice__body-element">
            <div class="invoice__body-element-title">
                <h3>2. Development Mobile</h3>
                <h3>26750 DH</h3>
            </div>
            <ul class="invoice__body-element-list">
                <li>Design des Maquettes Mobiles sur Figma :<span>1500 DH</span></li>
                <li>Application Mobile Android :<span>9000 DH</span></li>
                <li>Application Mobile IOS :<span>15000 DH</span></li>
                <li>Apple Developer Account Pour Déploiment :<span>1000 DH</span></li>
                <li>Play Store Account pour Déploiment :<span>250 DH</span></li>
            </ul>
        </div>
        
        <div class="invoice__body-element">
            <div class="invoice__body-element-title">
                <h3>3. Infastructure & Déploiement</h3>
                <h3>10500 DH</h3>
            </div>
            <ul class="invoice__body-element-list">
                <li>Infastructure (AWS Cloud): <span>4000 DH</span></li>
                <li>Déploiement: <span>6000 DH</span></li>
                <li>Compte AWS pour Déploiement: <span>500 Dh / Mois</span></li>
            </ul>
        </div>
        
        <div class="invoice__body-element">
            <div class="invoice__body-element-title">
                <h3>4. Support et Autres Services</h3>
                <h3>3000 DH</h3>
            </div>
            <ul class="invoice__body-element-list">
                <li>Maintenance et Support: <span>3000 DH / trimester</span></li>
                <li>Branding et identité visuelle: <span>OFFERT</span></li>
                <li>Tests Techniques: <span>OFFERT</span></li>
            </ul>
        </div> --}}

    </section>

    <section class="invoice__totality">
        <div class="invoice__totality-price">
            <h2>Total (HT)</h2>
            <h2>616.48 DH</h2>
        </div>
        <div class="invoice__totality-price">
            <h2>TVA 20%</h2>
            <h2>123.29 DH</h2>
        </div>
        <div class="invoice__totality-final">
            <h2>Total (TTC)</h2>
            <h2>739.77 DH</h2>
        </div>
    </section>

    <section class="invoice__price_in_letters">
        <p>Arreté la présente facture à la somme de <span>*** sept cent trente-neuf virgule soixante-dix-sept dirhams ***</span></p>
    </section>

    <section class="invoice__rules_of_payment">
        <h3 class="invoice__rules_of_payment-title">Modalités de Paiement :</h3>
        <ul class="invoice__rules_of_payment-list">
            <li>Virement bancaire.</li>
        </ul>
    </section>
    
    <section class="invoice__bank_info">
        <h3 class="invoice__bank_info-title">Coordonnees Bancaires :</h3>
        <ul class="invoice__bank_info-list">
            <li>Nom de la banque: <span>BANK OF AFRICA</span></li>
            <li>References Bancaires: <span>011 780 0000842100008113 70</span></li>
            <li>BIC - SWIFT: <span>BMCEMAMC</span></li>
        </ul>
    </section>


    <footer class="invoice__footer">
        <div class="invoice__footer-top">
            <p>RC: 583011</p>
            <p>-</p>
            <p>ICE: 003288047000041</p>
            <p>-</p>
            <p>IF: 53772295</p>
            <p>-</p>
            <p>TP: 32502396</p>
        </div>
        <div class="invoice__footer-bottom">
            <p>91 Rue Ben Radi Slaoui ETG 3 APPT 20 Belvedere - Casablanca</p>
        </div>
    </footer>


    {{-- hightly bad Practice --}}
    <div class="invoice__stamp">
        <img src="/logos/cachet.png" alt="">
        <img src="/logos/signature.png" alt="">
    </div>

</body>


</html>