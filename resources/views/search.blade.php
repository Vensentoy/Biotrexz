@extends('layouts.main')

@section('content')
<style>
body {
  font-family: Arial, sans-serif;
  background: #fff;
  margin: 0;
}

/* ======= PRODUCT GRID ======= */
.search-heading {
  font-size: 40px;
  font-weight: bold;
  padding-left: 60px;
}
.items-count {
  font-size: 16px;
  color: #555;
  margin-bottom: 20px;
  padding-left: 65px;
}
.product-grid {
  display: flex;
  gap: 111px;
  flex-wrap: wrap;
  margin: 40px 0 120px;
  padding-left: 65px;
}
.product-card {
  border: 2px solid #000;
  border-radius: 8px;
  width: 220px;
  padding: 10px;
  text-align: center;
  position: relative;
  transition: 0.3s;
}
.product-card:hover {
  transform: scale(1.02);
}
.product-card img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 6px;
  cursor: pointer;
}
.product-name {
  font-weight: bold;
  font-size: 16px;
  margin-bottom: 8px;
}
.product-price {
  color: #333;
  font-size: 15px;
}

/* ======= MODAL ======= */
.modal {
  display: none;
  position: fixed;
  z-index: 9999;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
}
.modal[aria-hidden="false"] {
  display: flex;
}
.modal-content {
  width: 850px;
  height: 480px;
  display: flex;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  animation: fadeIn 0.3s ease-in-out;
}
@keyframes fadeIn {
  from {opacity: 0; transform: scale(.95);}
  to {opacity: 1; transform: scale(1);}
}
.modal-left {
  flex: 1;
  text-align: center;
  position: relative;
  padding: 25px;
}
.modal-left img {
  width: 100%;
  max-width: 350px;
  border-radius: 0;
  transition: opacity 0.3s ease;
}
.thumbnail-container {
  display: flex;
  justify-content: center;
  gap: 6px;
  margin-top: 8px;
}
.thumbnail-container img {
  width: 80px;
  height: 70px;
  border-radius: 5px;
  cursor: pointer;
  border: 2px solid transparent;
  transition: 0.3s;
}
.thumbnail-container img.active {
  border-color: #000;
}
.thumbnail-container img:hover {
  border-color: #555;
}
.nav-btn {
  position: absolute;
  top: 45%;
  transform: translateY(-50%);
  font-size: 20px;
  background: rgba(255,255,255,0.8);
  border: none;
  cursor: pointer;
  border-radius: 100%;
  width: 38px;
  height: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.3s;
}
.nav-btn:hover {
  background: #000;
  color: #fff;
}
.prev-btn { left: 15px; }
.next-btn { right: 15px; }

.modal-right {
  flex: 1;
  padding: 30px;
}
.modal-right h2 {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 12px;
}
.modal-price {
  font-size: 20px;
  color: #222;
  font-weight: bold;
  margin-bottom: 20px;
}
#colorOptions span, #sizeOptions span {
  display: inline-block;
  margin: 5px;
  padding: 7px 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  cursor: pointer;
  transition: .3s;
}
#colorOptions span:hover, #sizeOptions span:hover {
  background: #000;
  color: #fff;
}
#colorOptions span.selected, #sizeOptions span.selected {
  background: #000;
  color: #fff;
  border-color: #000;
}
.size-soldout {
  background: #ccc !important;
  color: #fff !important;
  cursor: not-allowed;
}
.modal-actions {
  display: flex;
  gap: 12px;
  margin-top: 25px;
}
.add-to-cart, .buy-now {
  flex: 1;
  border: none;
  border-radius: 6px;
  padding: 12px 0;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}
.add-to-cart {
  background: #000;
  color: #fff;
}
.add-to-cart:hover {
  background: #333;
}
.buy-now {
  background: #e91e63;
  color: #fff;
}
.close-btn {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 28px;
  cursor: pointer;
}
</style>

<h2 class="search-heading">Search Results for "{{ $query }}"</h2>

@if(!empty($results) && count($results) > 0)
<div class="product-grid">
  @foreach($results as $product)
  <div class="product-card" data-id="{{ $product['id'] }}">
    <div class="image-container">
      <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
    </div>
    <div class="product-name">{{ $product['name'] }}</div>
    <div class="product-price">₱{{ number_format($product['price'], 2) }}</div>
  </div>
  @endforeach
</div>
@else
<p style="margin-left:60px;">No products found.</p>
@endif

<!-- ======= MODAL ======= -->
<div id="productModal" class="modal" aria-hidden="true">
  <div class="modal-content">
    <span class="close-btn" aria-label="Close">&times;</span>

    <div class="modal-left">
      <button class="nav-btn prev-btn" onclick="prevImage()">&#10094;</button>
      <img id="mainImage" src="" alt="Product Image">
      <button class="nav-btn next-btn" onclick="nextImage()">&#10095;</button>

      <div class="thumbnail-container" id="thumbnailContainer"></div>
    </div>

    <div class="modal-right">
      <h2 id="modalName"></h2>
      <p class="modal-price" id="modalPrice"></p>
      <div>
        <h4>Available Colors:</h4>
        <div id="colorOptions"></div>
      </div>
      <div>
        <h4>Available Sizes:</h4>
        <div id="sizeOptions"></div>
      </div>
      <div class="modal-actions">
        <button class="add-to-cart">Add to Cart</button>
       <!--<button class="buy-now">Buy Now</button>-->
      </div>
    </div>
  </div>
</div>

<script>
// ======= PRODUCT DATA (Example subset for demo) =======
window.PRODUCTS = [
  {
    id: 1,
    name: 'Combs Tech Mk.02 Boots',
    price: '₱2,996.00',
    images: [
      '{{ asset("images/boots1.png") }}',
      '{{ asset("images/boots1_side.png") }}',
      '{{ asset("images/boots1_back.png") }}'
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL']
  },
  {
    id: 2,
    name: 'Anistone Tall Leather Biker Boots',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/boots2.png") }}',
      '{{ asset("images/boots2_side.png") }}',
      '{{ asset("images/boots2_back.png") }}'
    ],
    colors: ['Black', 'Tan'],
    sizes: ['S', 'M', 'L', 'XL']
  },
  {
    id: 3,
    name: 'Jarick II Leather Lace-Up Boots',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/boots3.png") }}',
      '{{ asset("images/boots3_side.png") }}',
      '{{ asset("images/boots3_back.png") }}'
    ],
    colors: ['Brown', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['L']
  },
  {
    id: 4,
    name: 'Leonore Faux Flower Boots',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/boots4.png") }}',
      '{{ asset("images/boots4_side.png") }}',
      '{{ asset("images/boots4_back.png") }}'
    ],
    colors: ['Black'],
    sizes: ['S', 'M', 'L'],
    soldOut: []
  },
  {
    id: 5,
    name: 'Classic Slip-On Checkerboard Lowcut',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/lowcut1.png") }}',
      '{{ asset("images/lc1.png") }}',
      '{{ asset("images/lcback1.png") }}'
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 6,
    name: "Blank & White Old Skool Lowcut",
    price: '₱3,956.00',
    images: [
      '{{ asset("images/lowcut2.png") }}',
      '{{ asset("images/lc2.png") }}',
      '{{ asset("images/lcback2.png") }}'
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 7,
    name: 'Super Lowpro Collapse Lowcut',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/lowcut3.png") }}',
      '{{ asset("images/lc3.png") }}',
      '{{ asset("images/lcback3.png") }}'
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 8,
    name: 'Knu Skool Decon Lowcut',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/lowcut4.png") }}',
      '{{ asset("images/lc4.png") }}',
      '{{ asset("images/lcback4.png") }}'
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 9,
    name: 'Shadow Skull 1461 Loafers Shoes',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/loafers1.png") }}',
      '{{ asset("images/l1.png") }}',
      '{{ asset("images/lapalapa1.png") }}'
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 10,
    name: "Blacksmith's March Loafers Shoes",
    price: '₱3,956.00',
    images: [
      '{{ asset("images/loafers2.png") }}',
      '{{ asset("images/l2.png") }}',
      '{{ asset("images/lapalapa2.png") }}'
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 11,
    name: 'Monk Celestial Moth Loafers Shoes',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/loafers3.png") }}',
      '{{ asset("images/l3.png") }}',
      '{{ asset("images/lapalapa1.png") }}'
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 12,
    name: 'Midnight Workman Loafers Shoes',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/loafers4.png") }}',
      '{{ asset("images/l4.png") }}',
      '{{ asset("images/lapalapa2.png") }}'
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 13,
    name: 'Casual Motion Clogs Slipper',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/slippers1.png") }}',
      '{{ asset("images/sl1.png") }}',
      '{{ asset("images/slback1.png") }}'
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 14,
    name: "All-Day Comfort Slippers",
    price: '₱3,956.00',
    images: [
      '{{ asset("images/slippers2.png") }}',
      '{{ asset("images/sl2.png") }}',
      '{{ asset("images/slback2.png") }}'
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 15,
    name: 'Minimal Motion Crocs Slipper',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/slippers3.png") }}',
      '{{ asset("images/sl3.png") }}',
      '{{ asset("images/slback3.png") }}'
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 16,
    name: 'Downtown Workman Hustle Slipper',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/slippers4.png") }}',
      '{{ asset("images/sl4.png") }}',
      '{{ asset("images/slback4.png") }}'
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 17,
    name: 'Luxe Black Reverie Sneakers',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/sneakers1.png") }}',
      '{{ asset("images/sn1.png") }}',
      '{{ asset("images/sback1.png") }}'
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 18,
    name: "Sleek Form Motion Sneakers",
    price: '₱3,956.00',
    images: [
      '{{ asset("images/sneakers2.png") }}',
      '{{ asset("images/sn2.png") }}',
      '{{ asset("images/sback2.png") }}'
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 19,
    name: 'Asphalt Drift Horizon Sneakers',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/sneakers3.png") }}',
      '{{ asset("images/sn3.png") }}',
      '{{ asset("images/sback3.png") }}'
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 20,
    name: 'Odyssey BMX Proof Wafflecup Sneakers',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/sneakers4.png") }}',
      '{{ asset("images/sn4.png") }}',
      '{{ asset("images/sback4.png") }}'
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
  id: 21,
    name: 'Night Jaw Tshirt',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/mentshirt1.png") }}',
      '{{ asset("images/mentshirt1_back.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 22,
    name: 'Camo Shark Bite Tshirt',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/mentshirt2.png") }}',
      '{{ asset("images/mentshirt2_back.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 23,
    name: 'Skull Chomp Tshirt',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/mentshirt3.png") }}',
      '{{ asset("images/mentshirt3_back.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 24,
    name: 'Split Camo Shark Tshirt',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/mentshirt4.png") }}',
      '{{ asset("images/mentshirt4_back.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
  id: 25,
    name: 'City Vibe Muscle Tank Top',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/mensleeveless1.png") }}',
      '{{ asset("images/mensleevelessback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 26,
    name: 'Weekend Chill Peak Tank Top',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/mensleeveless2.png") }}',
      '{{ asset("images/mensleevelessback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 27,
    name: 'Street Core Blue Jersey Tank Top',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/mensleeveless3.png") }}',
      '{{ asset("images/mensleevelessback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 28,
    name: 'Quiet Edge Tone Brown Tank Top',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/mensleeveless4.png") }}',
      '{{ asset("images/mensleevelessback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
  id: 29,
    name: 'Black Leather Shark Full-Zip Sweatshirt',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/mensweatshirt1.png") }}',
      '{{ asset("images/msweatshirtback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 30,
    name: 'Black Tribal Spike Graphic Sweatshirt',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/mensweatshirt2.png") }}',
      '{{ asset("images/msweatshirtback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 31,
    name: 'Split Camo Shark Full-Zip Sweatshirt',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/mensweatshirt3.png") }}',
      '{{ asset("images/msweatshirtback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 32,
    name: 'Black Cross & Flame Patch Sweatshirt',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/mensweatshirt4.png") }}',
      '{{ asset("images/msweatshirtback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
{
    id: 33,
    name: 'Bleach-Out Grunge Wide-Leg Denim',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/menjeans1.png") }}',
      '{{ asset("images/mjeansback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 34,
    name: 'Monochrome Star Graffiti Patchwork Denim',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/menjeans2.png") }}',
      '{{ asset("images/mjeansback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 35,
    name: 'Red-Lined Extreme Shredded Denimll Chomp Tee',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/menjeans3.png") }}',
      '{{ asset("images/mjeansback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 36,
    name: 'Wide-Leg Grunge Art Denim',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/menjeans4.png") }}',
      '{{ asset("images/mjeansback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 37,
    name: 'Black Leather Shark Full-Zip Hoodie',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/menjogger1.png") }}',
      '{{ asset("images/menjoggerback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 38,
    name: 'Black Tribal Spike Graphic Hoodie',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/menjogger2.png") }}',
      '{{ asset("images/menjoggerback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 39,
    name: 'Split Camo Shark Full-Zip Hoodie',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/menjogger3.png") }}',
      '{{ asset("images/menjoggerback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 40,
    name: 'Black Cross & Flame Patch Zip-Up',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/menjogger4.png") }}',
      '{{ asset("images/menjoggerback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 41,
    name: 'Night Cityline Denim Jorts',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/menjorts1.png") }}',
      '{{ asset("images/menjortsback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 42,
    name: 'Offbeat Classic Pattern Jorts',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/menjorts2.png") }}',
      '{{ asset("images/menjortsback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 43,
    name: 'The Gentle Standard Cool Jorts',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/menjorts3.png") }}',
      '{{ asset("images/menjortsback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 44,
    name: 'The Smoke Ash Line Denim Jorts',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/menjorts4.png") }}',
      '{{ asset("images/menjortsback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
  id: 45,
    name: 'The Martial Noble Black Bag',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/menbag1.png") }}',
      '{{ asset("images/menbagback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 46,
    name: 'Pure Craft Blue Belt Bag',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/menbag2.png") }}',
      '{{ asset("images/menbagback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 47,
    name: 'The Artisan Carry Essential Bag',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/menbag3.png") }}',
      '{{ asset("images/menbagback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 48,
    name: 'The Noir Black Shoulder Bag',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/menbag4.png") }}',
      '{{ asset("images/menbagback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 49,
    name: 'Prestige Chrono Executive Watch',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/menwatch1.png") }}',
      '{{ asset("images/menwatchback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 50,
    name: 'Modern Era Brown Timepiece Watch',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/menwatch2.png") }}',
      '{{ asset("images/menwatchback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 51,
    name: 'Black Legacy Label Edition Watch',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/menwatch3.png") }}',
      '{{ asset("images/menwatchback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 52,
    name: 'The Silver Empire Watch',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/menwatch4.png") }}',
      '{{ asset("images/menwatchback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 53,
    name: 'Appaunus Sophist Street Cap',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/menhats1.png") }}',
      '{{ asset("images/menhatsback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 54,
    name: 'True Indigo Denim Series Cap',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/menhats2.png") }}',
      '{{ asset("images/menhatsback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 55,
    name: 'Signature Cream Desert Collection Cap',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/menhats3.png") }}',
      '{{ asset("images/menhatsback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 56,
    name: 'Heritage Bare Minimal Cap',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/menhats4.png") }}',
      '{{ asset("images/menhatsback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 57,
    name: 'Pink Camo Shark Face Tshirt',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/womentshirt1.png") }}',
      '{{ asset("images/wtshirtback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 58,
    name: 'Marine Life Distressed Tshirt',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/womentshirt2.png") }}',
      '{{ asset("images/wtshirtback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 59,
    name: 'Vintage Orca & Dolphin Sunset Tshirt',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/womentshirt3.png") }}',
      '{{ asset("images/wtshirtback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 60,
    name: 'Midnight Workman Classic Tshirt',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/womentshirt4.png") }}',
      '{{ asset("images/wtshirtback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 61,
    name: 'Mock-Neck Zip-Up Crop Top',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/womentops1.png") }}',
      '{{ asset("images/wtopsback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 62,
    name: 'Slouchy Crop Top',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/womentops2.png") }}',
      '{{ asset("images/wtopsback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 63,
    name: 'Shrunken Crop Top',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/womentops3.png") }}',
      '{{ asset("images/wtopsback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 64,
    name: 'Baby Tee Crop Top',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/womentops4.png") }}',
      '{{ asset("images/wtopsback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 65,
    name: 'Moonface V-neck Sweater',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/wsweater1.png") }}',
      '{{ asset("images/wsweaterback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 66,
    name: 'Graphic Print Crew Neck Sweater',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/wsweater2.png") }}',
      '{{ asset("images/wsweaterback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 67,
    name: 'Embroidered Polo Sweater',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/wsweater3.png") }}',
      '{{ asset("images/wsweaterback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 68,
    name: 'Star Moonface Logo Cropped Sweater',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/wsweater4.png") }}',
      '{{ asset("images/wsweaterback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 69,
    name: 'Star Patchwork Raw-Edge Jeans',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/womenjeans1.png") }}',
      '{{ asset("images/wjeansback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 70,
    name: 'Heart Buckle Low-Rise Flare Jeans',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/womenjeans2.png") }}',
      '{{ asset("images/wjeansback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 71,
    name: 'Acid Wash Frayed Wide-Leg Jeans',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/womenjeans3.png") }}',
      '{{ asset("images/wjeansback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 72,
    name: 'Extreme Layered Rip & Flare Jeans',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/womenjeans4.png") }}',
      '{{ asset("images/wjeansback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 73,
    name: 'Raw-Hem Cream Cargo Shorts',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/womenshorts1.png") }}',
      '{{ asset("images/wshortsbback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 74,
    name: 'Chocolate Crushed Velvet Lounge Shorts',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/womenshorts2.png") }}',
      '{{ asset("images/wshortsbback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 75,
    name: 'Vintage-Wash Graphic Denim Shorts',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/womenshorts3.png") }}',
      '{{ asset("images/wshortsbback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 76,
    name: 'Classic Camo Cargo Shorts',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/womenshorts4.png") }}',
      '{{ asset("images/wshortsback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 77,
    name: 'Light Wash Pleated Denim Mini Skirt',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/womenskirt1.png") }}',
      '{{ asset("images/wskirtback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 78,
    name: 'Vintage Wash Denim Cargo Mini Skirt',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/womenskirt2.png") }}',
      '{{ asset("images/wskirtback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 79,
    name: 'Dark Wash A-Line Mini Skirt',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/womenskirt3.png") }}',
      '{{ asset("images/wskirtback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 80,
    name: 'Charcoal Ruched Nylon Cargo Midi Skirt',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/womenskirt4.png") }}',
      '{{ asset("images/wskirtback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 81,
    name: 'The Martial Noble Black Bag',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/wbag1.png") }}',
      '{{ asset("images/wbagback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 82,
    name: 'Pure Craft Blue Belt Bag',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/wbagback2.png") }}',
      '{{ asset("images/wbag2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 83,
    name: 'The Artisan Carry Essential Bag',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/wbag3.png") }}',
      '{{ asset("images/wbagback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 84,
    name: 'The Noir Black Shoulder Bag',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/wbag4.png") }}',
      '{{ asset("images/wbagback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 85,
    name: 'Sparkling Heart Halo Pendant Necklace',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/wnecklace1.png") }}',
      '{{ asset("images/wnecklaceback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 86,
    name: 'Two tone Intertwined Circles Necklace',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/wnecklace2.png") }}',
      '{{ asset("images/wnecklaceback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 87,
    name: 'Sparkling Infinity Collier Necklace',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/wnecklace3.png") }}',
      '{{ asset("images/wnecklaceback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 88,
    name: 'Herbarium Cluster Pendant Necklace',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/wnecklace4.png") }}',
      '{{ asset("images/wnecklaceback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 89,
    name: 'Outta Love Sunglasses',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/wglasses1.png") }}',
      '{{ asset("images/wglassesback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 90,
    name: 'Cat Eye Sunglasses',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/wglasses2.png") }}',
      '{{ asset("images/wglassesback2.png") }}',

    ],
    colors: ['Black', 'Camo', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 91,
    name: 'Aviator Sunglasses',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/wglasses3.png") }}',
      '{{ asset("images/wglassesback3.png") }}',
    ],
    colors: ['Black', 'White', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 92,
    name: 'Rectangle Sunglasses',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/wglasses4.png") }}',
      '{{ asset("images/wglassesback4.png") }}',
    ],
    colors: ['Brown', 'Black', 'Green'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 93,
    name: 'Kids Camo Ape Tshirt',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/kidshirt1.png") }}',
      '{{ asset("images/kshirtback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 94,
    name: 'Apunvs Graphic Tshirt',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/kidshirt2.png") }}',
      '{{ asset("images/kshirtback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 95,
    name: 'Black The Shark Tshirt',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/kidshirt3.png") }}',
      '{{ asset("images/kshirtback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 96,
    name: 'Blue & White Tshirt',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/kidshirt4.png") }}',
      '{{ asset("images/kshirtback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 97,
    name: 'Kids Milo Face Tank Top',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/ksleeveless1.png") }}',
      '{{ asset("images/ksleeveless1.1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 98,
    name: 'Kids Baby Milo Tie Dye Tank Top',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/ksleeveless2.png") }}',
      '{{ asset("images/ksleeveless2.2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 99,
    name: 'Kids Pullover Hoodie Tank Top',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/ksleeveless3.png") }}',
      '{{ asset("images/ksleeveless3.3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 100,
    name: 'Vintage Blue White Camo Tank Top',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/ksleeveless4.png") }}',
      '{{ asset("images/ksleeveless4.4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 101,
    name: 'Camo Jacquard Baby Sweatshirts',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/ksweatshirst1.png") }}',
      '{{ asset("images/ksweatshirstback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 102,
    name: 'Baby Milo Friends Sweatshirts',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/ksweatshirst2.png") }}',
      '{{ asset("images/ksweatshirstback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 103,
    name: 'College Logo Pattern Loose Sweatshirts',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/ksweatshirstback3.png") }}',
      '{{ asset("images/ksweatshirst3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 104,
    name: 'Kids 1st Camo College Pullover Sweatshirts',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/ksweatshirstback4.png") }}',
      '{{ asset("images/ksweatshirst4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 105,
    name: 'Star Patchwork Raw-Edge Jeans',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/kjeans1.png") }}',
      '{{ asset("images/kjeansback.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 106,
    name: 'Heart Buckle Low-Rise Flare Jeans',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/kjeans2.png") }}',
      '{{ asset("images/kjeansback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 107,
    name: 'Acid Wash Frayed Wide-Leg Jeans',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/kjeans3.png") }}',
      '{{ asset("images/kjeansback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 108,
    name: 'Extreme Layered Rip & Flare Jeans',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/kjeans4.png") }}',
      '{{ asset("images/kjeansback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 109,
    name: 'Kids 1st Camo Patch Print Joggers',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/kjoggers1.png") }}',
      '{{ asset("images/kjoggers1.1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 110,
    name: 'Kids Banana Milo Balloon Joggers',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/kjoggers2.png") }}',
      '{{ asset("images/kjoggers2.2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 111,
    name: 'Kids B Patch Jogger',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/kjoggers3.png") }}',
      '{{ asset("images/kjoggers3.3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 112,
    name: 'Kids Milo Face Jogger',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/kjoggers4.png") }}',
      '{{ asset("images/kjoggers4.4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 113,
    name: 'Kids Super Black Short',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/kshorts1.png") }}',
      '{{ asset("images/kshortback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 114,
    name: 'Kids Milo Face 10 Oz Stretch Denim Short',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/kshorts2.png") }}',
      '{{ asset("images/kshortback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 115,
    name: 'Kids 1st Camo Shark Beach Short',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/kshorts3.png") }}',
      '{{ asset("images/kshortback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 116,
    name: 'Kids Milo Assorted Climbing Short',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/kshorts4.png") }}',
      '{{ asset("images/kshortback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 117,
    name: 'Football Bear Backpack Bag',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/kbags1.png") }}',
      '{{ asset("images/kbags1.1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 118,
    name: 'Bluey Backpack Bag',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/kbags2.png") }}',
      '{{ asset("images/kbags2.2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 119,
    name: 'Treehouse Phineas Mini Backpack Bag',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/kbags3.png") }}',
      '{{ asset("images/kbags3.3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 120,
    name: 'Aviator Mouse Backpack Bag',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/kbags4.png") }}',
      '{{ asset("images/kbags4.4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 121,
    name: 'Double Doc Socks',
    price: '₱5,266.00',
    images: [
      '{{ asset("images/ksocks1.png") }}',
      '{{ asset("images/ksocksback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 122,
    name: 'Fur Organic Cotton Socks',
    price: '₱3,956.00',
    images: [
      '{{ asset("images/ksocks2.png") }}',
      '{{ asset("images/ksocksback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 123,
    name: 'Soundwaves Socks',
    price: '₱4,095.00',
    images: [
      '{{ asset("images/ksocks3.png") }}',
      '{{ asset("images/ksocksback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 124,
    name: 'Frill Cotton Blend Socks',
    price: '₱2,955.00',
    images: [
      '{{ asset("images/ksocks4.png") }}',
      '{{ asset("images/ksocksback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },
  {
    id: 125,
    name: 'Funko Pop Animation One Piece Toy',
    price: '₱999.00',
    images: [
      '{{ asset("images/ktoy1.png") }}',
      '{{ asset("images/ktoyback1.png") }}',
    ],
    colors: ['Black', 'Gray'],
    sizes: ['S', 'M', 'L', 'XL', 'XXL'],
    soldOut: ['XL']
  },
  {
    id: 126,
    name: 'Buzz Bee Air Armory Blaster Toy',
    price: '₱459.00',
    images: [
      '{{ asset("images/ktoy2.png") }}',
      '{{ asset("images/ktoyback2.png") }}',
    ],
    colors: ['Black', 'Brown'],
    sizes: ['S', 'M', 'L'],
    soldOut: ['L']
  },
  {
    id: 127,
    name: 'Police Patrol Kiddie Ride-On Toy',
    price: '₱895.00',
    images: [
      '{{ asset("images/ktoy3.png") }}',
      '{{ asset("images/ktoyback3.png") }}',
    ],
    colors: ['Black', 'Purple'],
    sizes: ['S', 'M', 'L', 'XL'],
    soldOut: ['S', 'XL']
  },
  {
    id: 128,
    name: 'Barbie Baby Doctor Careers Toy',
    price: '₱399.00',
    images: [
      '{{ asset("images/ktoy4.png") }}',
      '{{ asset("images/ktoyback4.png") }}',
    ],
    colors: ['Brown', 'Black'],
    sizes: ['M', 'L', 'XL'],
    soldOut: []
  },  
];

const modal = document.getElementById('productModal');
  const mainImage = document.getElementById('mainImage');
  const thumbnailContainer = document.getElementById('thumbnailContainer');
  const modalName = document.getElementById('modalName');
  const modalPrice = document.getElementById('modalPrice');
  const colorOptions = document.getElementById('colorOptions');
  const sizeOptions = document.getElementById('sizeOptions');
  const addToCartBtn = document.querySelector('.add-to-cart');
  const buyNowBtn = document.querySelector('.buy-now');
  let selectedColor = null;
  let selectedSize = null;
  let currentProduct = null;
  let currentImageIndex = 0;

  // ======= OPEN MODAL =======
  document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', () => {
      const id = parseInt(card.dataset.id);
      const product = window.PRODUCTS.find(p => p.id === id);
      if (!product) return;

      currentProduct = product;
      selectedColor = null;
      selectedSize = null;
      currentImageIndex = 0;

      modal.dataset.productId = id; // store ID
      modalName.textContent = product.name;
      modalPrice.textContent = product.price;
      updateMainImage();

      thumbnailContainer.innerHTML = product.images
        .map((img, i) => `<img src="${img}" alt="" class="${i === 0 ? 'active' : ''}">`)
        .join('');

      thumbnailContainer.querySelectorAll('img').forEach((thumb, i) => {
        thumb.addEventListener('click', () => {
          currentImageIndex = i;
          updateMainImage();
        });
      });

      colorOptions.innerHTML = product.colors
        .map(c => `<span>${c}</span>`)
        .join('');
      colorOptions.querySelectorAll('span').forEach(span => {
        span.addEventListener('click', () => {
          colorOptions.querySelectorAll('span').forEach(s => s.classList.remove('selected'));
          span.classList.add('selected');
          selectedColor = span.textContent;
        });
      });

      sizeOptions.innerHTML = product.sizes
        .map(s => `<span class="${product.soldOut?.includes(s) ? 'size-soldout' : ''}">${s}${product.soldOut?.includes(s) ? ' (Sold Out)' : ''}</span>`)
        .join('');
      sizeOptions.querySelectorAll('span').forEach(span => {
        if (!span.classList.contains('size-soldout')) {
          span.addEventListener('click', () => {
            sizeOptions.querySelectorAll('span').forEach(s => s.classList.remove('selected'));
            span.classList.add('selected');
            selectedSize = span.textContent;
          });
        }
      });

      modal.setAttribute('aria-hidden', 'false');
    });
  });

  // ======= MODAL CLOSE =======
  function closeModal() {
    modal.setAttribute('aria-hidden', 'true');
  }
  document.querySelector('.close-btn').addEventListener('click', closeModal);
  window.onclick = e => { if (e.target === modal) closeModal(); };

  // ======= IMAGE NAVIGATION =======
  function updateMainImage() {
    if (!currentProduct) return;
    mainImage.style.opacity = 0;
    setTimeout(() => {
      mainImage.src = currentProduct.images[currentImageIndex];
      mainImage.style.opacity = 1;
    }, 200);
    thumbnailContainer.querySelectorAll('img').forEach((thumb, i) => {
      thumb.classList.toggle('active', i === currentImageIndex);
    });
  }
  window.nextImage = () => {
    currentImageIndex = (currentImageIndex + 1) % currentProduct.images.length;
    updateMainImage();
  };
  window.prevImage = () => {
    currentImageIndex = (currentImageIndex - 1 + currentProduct.images.length) % currentProduct.images.length;
    updateMainImage();
  };

  // ======= CSRF HELPER =======
  function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]')?.content;
  }

  // ======= POST FUNCTION =======
  async function postAddToCart(payload, endpoint) {
    try {
      const res = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': getCsrf()
        },
        body: JSON.stringify(payload),
        credentials: 'same-origin'
      });

      if (!res.ok) {
        let errText = 'Request failed.';
        try {
          const j = await res.json();
          errText = j.message || errText;
        } catch (_) {
          if (res.status === 419) errText = 'Session expired (419). Please refresh and try again.';
          if (res.status === 401) errText = 'Please login to continue.';
        }
        return { success: false, message: errText };
      }

      return await res.json();
    } catch (err) {
      console.error('Cart error:', err);
      return { success: false, message: 'Network error. Please check your connection.' };
    }
  }

  // ======= ADD TO CART =======
  if (addToCartBtn) {
    addToCartBtn.addEventListener('click', async () => {
      if (!selectedColor || !selectedSize) {
        alert('Please select a color and size.');
        return;
      }

      const payload = {
        product_id: modal.dataset.productId,
        product_name: modalName.textContent.trim(),
        price: modalPrice.textContent.replace(/[₱,]/g, '').trim(),
        color: selectedColor,
        size: selectedSize,
        image: mainImage.src.split('/').pop()
      };

      const result = await postAddToCart(payload, '/cart/add');

      if (result.success) {
        alert('✅ ' + (result.message || 'Added to cart!'));
        closeModal();
        window.location.href = '/cart';
      } else {
        alert(result.message || 'Something went wrong while adding to cart.');
      }
    });
  }

  // ======= BUY NOW =======
  if (buyNowBtn) {
    buyNowBtn.addEventListener('click', async () => {
      if (!selectedColor || !selectedSize) {
        alert('Please select a color and size.');
        return;
      }

      const payload = {
        product_id: modal.dataset.productId,
        product_name: modalName.textContent.trim(),
        price: modalPrice.textContent.replace(/[₱,]/g, '').trim(),
        color: selectedColor,
        size: selectedSize,
        image: mainImage.src.split('/').pop()
      };

      const result = await postAddToCart(payload, '/cart/buy-now');

      if (result.success) {
        closeModal();
        if (result.redirect) {
          window.location.href = result.redirect;
        } else {
          window.location.href = '/checkout';
        }
      } else {
        alert(result.message || 'Failed to proceed to checkout.');
      }
    });
  };
</script>
