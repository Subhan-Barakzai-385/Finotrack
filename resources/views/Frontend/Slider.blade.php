<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active " data-bs-interval="2000">
      <img class="d-block w-100 h-screen object-cover" src="{{ asset('assts/Images/1.avif') }}" alt="First slide">
    </div>
    <div class="carousel-item" data-bs-interval="2000">
      <img class="d-block w-100 h-screen object-cover" src="{{ asset('assts/Images/2.avif') }}" alt="Second slide">
    </div>
    <div class="carousel-item" data-bs-interval="2000">
      <img class="d-block w-100 h-screen object-cover" src="{{ asset('assts/Images/3.webp') }}" alt="Third slide">
    </div>
    <div class="carousel-item" data-bs-interval="2000">
      <img class="d-block w-100 h-screen object-cover" src="{{ asset('assts/Images/4.webp') }}" alt="Fourth slide">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
