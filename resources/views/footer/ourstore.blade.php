@extends('layouts.main')

@section('content')

<style>


.store-container {
  max-width: 1200px;
  margin: 50px auto;
  padding: 0 30px;
  text-align: center;
}

.store-container h1 {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 15px;
  border-bottom: 2px solid #000;
  display: inline-block;
  padding-bottom: 5px;
}

.store-container p {
  font-size: 16px;
  color: #444;
  margin-bottom: 30px;
}

.map-box {
  width: 100%;
  max-width: 900px;
  height: 500px;
  margin: 0 auto;
  border: 3px solid #000;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.map-box:hover {
  transform: scale(1.01);
}

.back-btn {
  background-color: #000;
  color: #fff;
  border: none;
  padding: 12px 25px;
  margin-top: 30px;
  cursor: pointer;
  font-weight: bold;
  letter-spacing: 1px;
  transition: background-color 0.3s ease, transform 0.2s;
}

.back-btn:hover {
  background-color: #444;
  transform: translateY(-2px);
}
</style>

<div class="store-container fade-in">
  <h1>OUR STORE</h1>
  <p>Visit our official store. We look forward to seeing you!</p>

  <div class="map-box">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d628.4744283829248!2d125.4091352!3d8.9739346!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3301c75cc7b62177%3A0xa070c18d7a4b62f8!2sWarehouse%20sa%20mga%20bayot!5e0!3m2!1sen!2sph!4v1729170000000!5m2!1sen!2sph"
      width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>

  <button class="back-btn" onclick="goBack()">BACK TO ABOUT US</button>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const fadeInEl = document.querySelector('.fade-in');
  setTimeout(() => fadeInEl.classList.add('visible'), 300);
});

function goBack() {
  window.location.href = "{{ url('/about') }}";
}
</script>

@endsection
