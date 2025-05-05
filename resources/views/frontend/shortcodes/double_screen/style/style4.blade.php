
<style>
 .double-screen-section {
  padding: 2rem;
  text-align: center;
}

.double-screen-section .title {
  font-size: 2rem;
  font-weight: bold;
  margin-bottom: 0.5rem;
}

.double-screen-section .subtitle {
  font-size: 1.2rem;
  margin-bottom: 2rem;
}

.image-row {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 2rem;
}

.image-card {
  flex: 1 1 400px;
  max-width: 500px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.image-card img {
  width: 100%;
  height: auto;
  border-radius: 10px;
  object-fit: cover;
}

.button-row {
  margin-top: 1rem;
  display: flex;
  gap: 1rem;
  justify-content: center;

}

/* Responsive adjustments */
@media (max-width: 768px) {
  .image-row {
    flex-direction: column;
    gap: 1.5rem;
  }

  .button-row {
    flex-direction: column;
  }
}

</style>
<section id="Tarifs" class="double-screen-section">
  <h1 class="title">Nos Offres et Tarifs SENIOP</h1>
  <p class="subtitle">Choisissez le plan qui correspond à vos besoins — pour les candidats et les recruteurs.</p>

  <div class="image-row">
    <!-- First image + button -->
    <div class="image-card">
      <img src="./bgs/about_overview/Cpriceing.png" alt="Candidat Pricing" />
      <div class="button-row">
        <x-primary_button path="https://seniop.com/payment_candidat_PREMIUM" text="UPGRADE TO PREMIUM"></x-primary_button>
      </div>
    </div>

    <!-- Second image + buttons -->
    <div class="image-card">
      <img src="./bgs/about_overview/Rpriceing.png" alt="Recruiter Pricing" />
      <div class="button-row">
        <x-primary_button path="https://seniop.com/payment_recruiter_BASIC" text="UPGRADE TO BASIC"></x-primary_button>
        <x-primary_button path="https://seniop.com/payment_recruiter_PREMIUM" text="UPGRADE TO PREMIUM"></x-primary_button>
      </div>
    </div>
  </div>
</section>
