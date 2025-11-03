@extends('layouts.main')

@section('content')

<style>

.about-container {
  max-width: 1200px;
  margin: 50px auto;
  padding: 0 30px;
  margin-top: 0px;
  margin-bottom: 30px;
}

.about-content img {
  flex: 1 1 45%;
  max-width: 100px; /* reduced from 550px to make it smaller */
  height: auto; /* keeps proper aspect ratio */
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
  transition: transform 0.4s ease;
  object-fit: cover; /* ensures clean resizing without distortion */
}

.about-container h1 {
  font-size: 32px;
  font-weight: 700;
  margin-top: 70px;
  margin-bottom: 10px;
  border-bottom: 2px solid #000;
  display: inline-block;
  padding-bottom: 5px;
  margin-top: 10px;
}

.about-container p.subtitle {
  font-size: 16px;
  color: #444;
  margin-bottom: 30px;
  font-weight:bold;
}

.about-content {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
  gap: 40px;
  margin-bottom: 40px;
}

.about-content img {
  flex: 1 1 45%;
  max-width: 550px;
  border-radius: 10px;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
  transition: transform 0.4s ease;
}

.about-content img:hover {
  transform: scale(1.02);
}

.about-text {
  flex: 1 1 45%;
  font-size: 15px;
  color: #333;
  line-height: 1.7;
  font-weight:bold;
}

.about-text p {
  margin-bottom: 12px;
  text-align: justify;
}

.button-group {
  margin-top: 40px;
  margin-bottom: 50px;
  display: flex;
  justify-content: center; /* centers horizontally */
  gap: 15px; /* adds space between buttons */
}

.button-group button {
  background-color: #222;
  color: #fff;
  border: none;
  padding: 15px 100px;
  cursor: pointer;
  font-weight: bold;
  letter-spacing: 1px;
  transition: background-color 0.3s ease, transform 0.2s;
  border-radius: 5px;
}

.button-group button:hover {
  background-color: #444;
  transform: translateY(-2px);
}

.fade-in {
  opacity: 0;
  transform: translateY(25px);
  transition: all 0.8s ease-in-out;
}

.fade-in.visible {
  opacity: 1;
  transform: translateY(0);
}

@media (max-width: 900px) {
  .about-content {
    flex-direction: column;
    align-items: center;
  }

  .about-text {
    text-align: center;
  }
}
</style>

<div class="about-container fade-in">
  <h1>ABOUT US</h1>
  <p class="subtitle">SHARKS is the original denim brand to introduce premium quality Cebuano selvage denim & custom distressing.</p>

  <div class="about-content">
    <img src="{{ asset('images/SHARKS.jpg') }}" alt="SHARKS">
    <div class="about-text">
      <p>SHARKS was founded in Basak Gate, Tamiya, Lapu-Lapu City, Cebu in 1991 and named after(ambot ni Marjoilaine Joy nganong Sharks name samo Website).</p>
      <p>Initially, only around 10 pairs of clothes a day were created, each one caringly hand-painted with the now famous shark logo. SHARKS captured the imagination of the detail-obsessed Japanese fashion crowd and spurred a revival of interest in vintage denim which spread around the world. Today SHARKS has gained critical acclaim, as one of the ultimate denim must-haves, and is internationally known and embraced by both collectors and hipsters alike.</p>
      <p>SHARKS was initially more a labour of love than a commercial venture and despite phenomenal success, SHARKS mission to create the highest quality products has remained unchanged. This underlying value defines SHARKS position as an icon in the history of clothes wear.</p>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const fadeInEl = document.querySelector('.fade-in');
  setTimeout(() => fadeInEl.classList.add('visible'), 300);
});

function showAlert(type) {
  if (type === 'rules') {
    alert("Redirecting to EVISU Rules page...");
  } else if (type === 'store') {
    alert("Redirecting to Our Store page...");
  }
}
</script>

@endsection
