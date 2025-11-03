<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $query = strtolower(trim($request->input('query', '')));

        // 🧩 Your products
        $products = [
            ['id'=>1,'name'=>'Combs Tech Mk.02 Boots','price'=>2996,'image'=>asset('images/boots1.png')],
            ['id'=>2,'name'=>'Anistone Tall Leather Biker Boots','price'=>3956,'image'=>asset('images/boots2.png')],
            ['id'=>3,'name'=>'Jarick II Leather Lace-Up Boots','price'=>4095,'image'=>asset('images/boots3.png')],
            ['id'=>4,'name'=>'Leonore Faux Flower Boots','price'=>2955,'image'=>asset('images/boots4.png')],
            ['id'=>5,'name'=>'Classic Slip-On Checkerboard Lowcut','price'=>5266,'image'=>asset('images/lowcut1.png')],
            ['id'=>6,'name'=>"Blank & White Old Skool Lowcut",'price'=>3956,'image'=>asset('images/lowcut2.png')],
            ['id'=>7,'name'=>'Super Lowpro Collapse Lowcut','price'=>4095,'image'=>asset('images/lowcut3.png')],
            ['id'=>8,'name'=>'Knu Skool Decon Lowcut','price'=>2955,'image'=>asset('images/lowcut4.png')],
            ['id'=>9,'name'=>'Shadow Skull 1461 Loafers Shoes','price'=>5266,'image'=>asset('images/loafers1.png')],
            ['id'=>10,'name'=>"Blacksmith's March Edition Loafers Shoes",'price'=>3956,'image'=>asset('images/loafers2.png')],
            ['id'=>11,'name'=>'Monk Celestial Moth Loafers Shoes','price'=>4095,'image'=>asset('images/loafers3.png')],
            ['id'=>12,'name'=>'Midnight Workman Loafers Shoes','price'=>2955,'image'=>asset('images/loafers4.png')],
            ['id'=>13,'name'=>'Casual Motion Clogs Slipper','price'=>5266,'image'=>asset('images/slippers1.png')],
            ['id'=>14,'name'=>"All-Day Comfort Slippers",'price'=>3956,'image'=>asset('images/slippers2.png')],
            ['id'=>15,'name'=>'Minimal Motion Crocs Slipper','price'=>4095,'image'=>asset('images/slippers3.png')],
            ['id'=>16,'name'=>'Downtown Workman Hustle Slipper','price'=>2955,'image'=>asset('images/slippers4.png')],
            ['id'=>17,'name'=>'Luxe Black Reverie Sneakers Shoes','price'=>5266,'image'=>asset('images/sneakers1.png')],
            ['id'=>18,'name'=>"Sleek Form Motion Sneakers Shoes",'price'=>3956,'image'=>asset('images/sneakers2.png')],
            ['id'=>19,'name'=>'Asphalt Drift Horizon Sneakers Shoes','price'=>4095,'image'=>asset('images/sneakers3.png')],
            ['id'=>20,'name'=>'Odyssey BMX Proof Wafflecup Sneakers Shoes','price'=>2955,'image'=>asset('images/sneakers4.png')],
            ['id'=>21,'name'=>'Night Jaws Tshirt','price'=>5266,'image'=>asset('images/mentshirt1.png')],
            ['id'=>22,'name'=>'Camo Shark Tshirt','price'=>3956,'image'=>asset('images/mentshirt2.png')],
            ['id'=>23,'name'=>'Skull Chomp Tshirt','price'=>4095,'image'=>asset('images/mentshirt3.png')],
            ['id'=>24,'name'=>'Split Camo Shark Tshirt','price'=>2955,'image'=>asset('images/mentshirt4.png')],
            ['id'=>25,'name'=>'City Vibe Muscle Tank Top','price'=>5266,'image'=>asset('images/mensleeveless1.png')],
            ['id'=>26,'name'=>'Weekend Chill Peak Tank Top','price'=>3956,'image'=>asset('images/mensleeveless2.png')],
            ['id'=>27,'name'=>'Street Core Blue Jersey Tank Top','price'=>4095,'image'=>asset('images/mensleeveless3.png')],
            ['id'=>28,'name'=>'Quiet Edge Tone Brown Tank Top','price'=>2955,'image'=>asset('images/mensleeveless4.png')],
            ['id'=>29,'name'=>'Black Leather Shark Full-Zip Sweatshirt','price'=>5266,'image'=>asset('images/mensweatshirt1.png')],
            ['id'=>30,'name'=>'Black Tribal Spike Graphic Sweatshirt','price'=>3956,'image'=>asset('images/mensweatshirt2.png')],
            ['id'=>31,'name'=>'Split Camo Shark Full-Zip Sweatshirt','price'=>4095,'image'=>asset('images/mensweatshirt3.png')],
            ['id'=>32,'name'=>'Black Cross & Flame Patch Sweatshirt','price'=>2955,'image'=>asset('images/mensweatshirt4.png')],
            ['id'=>33,'name'=>'Bleach-Out Grunge Wide-Leg Jeans','price'=>5266,'image'=>asset('images/menjeans1.png')],
            ['id'=>34,'name'=>'Monochrome Star Graffiti Denim Jeans','price'=>3956,'image'=>asset('images/menjeans2.png')],
            ['id'=>35,'name'=>'Red-Lined Extreme Shredded Jeans','price'=>4095,'image'=>asset('images/menjeans3.png')],
            ['id'=>36,'name'=>'Wide-Leg Grunge Art Denim Jeans','price'=>2955,'image'=>asset('images/menjeans4.png')],
            ['id'=>37,'name'=>'All-Day Comfort Fit Jogger','price'=>5266,'image'=>asset('images/menjogger1.png')],
            ['id'=>38,'name'=>'Pure Ease Cotton Jogger','price'=>3956,'image'=>asset('images/menjogger2.png')],
            ['id'=>39,'name'=>'Streetline Urban Drift Graffiti Jogger','price'=>4095,'image'=>asset('images/menjogger3.png')],
            ['id'=>40,'name'=>'Casual Summer Sleek Essential Jogger','price'=>2955,'image'=>asset('images/menjogger4.png')],
            ['id'=>41,'name'=>'Night Cityline Denim Jorts','price'=>5266,'image'=>asset('images/menjorts1.png')],
            ['id'=>42,'name'=>'Offbeat Classic Pattern Jorts','price'=>3956,'image'=>asset('images/menjorts2.png')],
            ['id'=>43,'name'=>'The Gentle Standard Cool Jorts','price'=>4095,'image'=>asset('images/menjorts3.png')],
            ['id'=>44,'name'=>'The Smoke Ash Line Denim Jorts','price'=>2955,'image'=>asset('images/menjorts4.png')],
            ['id'=>45,'name'=>'The Martial Noble Black Bag','price'=>5266,'image'=>asset('images/menbag1.png')],
            ['id'=>46,'name'=>'Pure Craft Blue Belt Bag','price'=>3956,'image'=>asset('images/menbag2.png')],
            ['id'=>47,'name'=>'The Artisan Carry Essential Bag','price'=>4095,'image'=>asset('images/menbag3.png')],
            ['id'=>48,'name'=>'The Noir Black Shoulder Bag','price'=>2955,'image'=>asset('images/menbag4.png')],
            ['id'=>49,'name'=>'Prestige Chrono Executive Watch','price'=>5266,'image'=>asset('images/menwatch1.png')],
            ['id'=>50,'name'=>'Modern Era Brown Timepiece Watch','price'=>3956,'image'=>asset('images/menwatch2.png')],
            ['id'=>51,'name'=>'Black Legacy Label Edition Watch','price'=>4095,'image'=>asset('images/menwatch3.png')],
            ['id'=>52,'name'=>'The Silver Empire Watch','price'=>2955,'image'=>asset('images/menwatch4.png')],
            ['id'=>53,'name'=>'Appaunus Sophist Street Cap','price'=>5266,'image'=>asset('images/menhats1.png')],
            ['id'=>54,'name'=>'True Indigo Denim Series Cap','price'=>3956,'image'=>asset('images/menhats2.png')],
            ['id'=>55,'name'=>'Signature Cream Desert Collection Cap','price'=>4095,'image'=>asset('images/menhats3.png')],
            ['id'=>56,'name'=>'Heritage Bare Minimal Cap','price'=>2955,'image'=>asset('images/menhats4.png')],
            ['id'=>57,'name'=>'Pink Camo Shark Face Tshirt','price'=>5266,'image'=>asset('images/womentshirt1.png')],
            ['id'=>58,'name'=>'Marine Life Distressed Tshirt','price'=>3956,'image'=>asset('images/womentshirt2.png')],
            ['id'=>59,'name'=>'Vintage Orca & Dolphin Sunset Tshirt','price'=>4095,'image'=>asset('images/womentshirt3.png')],
            ['id'=>60,'name'=>'Midnight Workman Classic Tshirt','price'=>2955,'image'=>asset('images/womentshirt4.png')],
            ['id'=>61,'name'=>'Mock-Neck Zip-Up Crop Top','price'=>5266,'image'=>asset('images/womentops1.png')],
            ['id'=>62,'name'=>'Slouchy Crop Top','price'=>3956,'image'=>asset('images/womentops2.png')],
            ['id'=>63,'name'=>'Shrunken Crop Top','price'=>4095,'image'=>asset('images/womentops3.png')],
            ['id'=>64,'name'=>'Baby Tee Crop Top','price'=>2955,'image'=>asset('images/womentops4.png')],
            ['id'=>65,'name'=>'Moonface V-neck Sweater','price'=>5266,'image'=>asset('images/wsweater1.png')],
            ['id'=>66,'name'=>'Graphic Print Crew Neck Sweater','price'=>3956,'image'=>asset('images/wsweater2.png')],
            ['id'=>67,'name'=>'Embroidered Polo Sweater','price'=>4095,'image'=>asset('images/wsweater3.png')],
            ['id'=>68,'name'=>'Star Moonface Logo Cropped Sweater','price'=>2955,'image'=>asset('images/wsweater4.png')],
            ['id'=>69,'name'=>'Star Patchwork Raw-Edge Jeans','price'=>5266,'image'=>asset('images/womenjeans1.png')],
            ['id'=>70,'name'=>'Heart Buckle Low-Rise Flare Jeans','price'=>3956,'image'=>asset('images/womenjeans2.png')],
            ['id'=>71,'name'=>'Acid Wash Frayed Wide-Leg Jeans','price'=>4095,'image'=>asset('images/womenjeans3.png')],
            ['id'=>72,'name'=>'Extreme Layered Rip & Flare Jeans','price'=>2955,'image'=>asset('images/womenjeans4.png')],
            ['id'=>73,'name'=>'Raw-Hem Cream Cargo Shorts','price'=>5266,'image'=>asset('images/womenshorts1.png')],
            ['id'=>74,'name'=>'Chocolate Crushed Velvet Lounge Shorts','price'=>3956,'image'=>asset('images/womenshorts2.png')],
            ['id'=>75,'name'=>'Vintage-Wash Graphic Denim Shorts','price'=>4095,'image'=>asset('images/womenshorts3.png')],
            ['id'=>76,'name'=>'Classic Camo Cargo Shorts','price'=>2955,'image'=>asset('images/womenshorts4.png')],
            ['id'=>77,'name'=>'Light Wash Pleated Denim Mini Skirt','price'=>5266,'image'=>asset('images/womenskirt1.png')],
            ['id'=>78,'name'=>'Vintage Wash Denim Cargo Mini Skirt','price'=>3956,'image'=>asset('images/womenskirt2.png')],
            ['id'=>79,'name'=>'Dark Wash A-Line Mini Skirt','price'=>4095,'image'=>asset('images/womenskirt3.png')],
            ['id'=>80,'name'=>'Charcoal Ruched Nylon Cargo Midi Skirt','price'=>2955,'image'=>asset('images/womenskirt4.png')],
            ['id'=>81,'name'=>'Blue MK Hand Bag','price'=>5266,'image'=>asset('images/wbag1.png')],
            ['id'=>82,'name'=>'Wherever She Goes Cary Bag','price'=>3956,'image'=>asset('images/wbagback2.png')],
            ['id'=>83,'name'=>'Classic Coach Charm Collection Bag','price'=>4095,'image'=>asset('images/wbag3.png')],
            ['id'=>84,'name'=>'Black Soft Leather Style Bag','price'=>2955,'image'=>asset('images/wbag4.png')],
            ['id'=>85,'name'=>'Sparkling Heart Halo Pendant Necklace','price'=>5266,'image'=>asset('images/wnecklace1.png')],
            ['id'=>86,'name'=>'Two tone Intertwined Circles Necklace','price'=>3956,'image'=>asset('images/wnecklace2.png')],
            ['id'=>87,'name'=>'VSparkling Infinity Collier Necklace','price'=>4095,'image'=>asset('images/wnecklace3.png')],
            ['id'=>88,'name'=>'Herbarium Cluster Pendant Necklace','price'=>2955,'image'=>asset('images/wnecklace4.png')],
            ['id'=>89,'name'=>'Outta Love Sunglasses','price'=>5266,'image'=>asset('images/wglasses1.png')],
            ['id'=>90,'name'=>'Cat Eye Sunglasses','price'=>3956,'image'=>asset('images/wglasses2.png')],
            ['id'=>91,'name'=>'Aviator Sunglasses','price'=>4095,'image'=>asset('images/wglasses3.png')],
            ['id'=>92,'name'=>'Rectangle Sunglasses','price'=>2955,'image'=>asset('images/wglasses4.png')],
            ['id'=>93,'name'=>'Kids Camo Ape Tshirt','price'=>5266,'image'=>asset('images/kidshirt1.png')],
            ['id'=>94,'name'=>'Apunvs Graphic Tshirt','price'=>3956,'image'=>asset('images/kidshirt2.png')],
            ['id'=>95,'name'=>'Black The Shark Tshirt','price'=>4095,'image'=>asset('images/kidshirt3.png')],
            ['id'=>96,'name'=>'Blue & White Tshirt','price'=>2955,'image'=>asset('images/kidshirt4.png')],
            ['id'=>97,'name'=>'Kids Milo Face Tank Top','price'=>1999,'image'=>asset('images/ksleeveless1.png')],
            ['id'=>98,'name'=>'Kids Baby Milo Tie Dye Tank Top','price'=>2496,'image'=>asset('images/ksleeveless2.png')],
            ['id'=>99,'name'=>'Kids Pullover Hoodie Tank Tops','price'=>889,'image'=>asset('images/ksleeveless3.png')],
            ['id'=>100,'name'=>'Vintage Blue White Camo Tank Tops','price'=>1105,'image'=>asset('images/ksleeveless4.png')],
            ['id'=>101,'name'=>'Camo Jacquard Baby Sweatshirts','price'=>1999,'image'=>asset('images/ksweatshirst1.png')],
            ['id'=>102,'name'=>'Baby Milo Friends Sweatshirts','price'=>2496,'image'=>asset('images/ksweatshirst2.png')],
            ['id'=>103,'name'=>'College Logo Pattern Loose Sweatshirts','price'=>889,'image'=>asset('images/ksweatshirstback3.png')],
            ['id'=>104,'name'=>'Kids 1st Camo College Pullover Sweatshirts','price'=>1105,'image'=>asset('images/ksweatshirstback4.png')],
            ['id'=>105,'name'=>'Kids 10oz Stretch Denim Tapered Jeans','price'=>5266,'image'=>asset('images/kjeans1.png')],
            ['id'=>106,'name'=>'Kids Baby Milo 10oz Denim Jeans','price'=>3956,'image'=>asset('images/kjeans2.png')],
            ['id'=>107,'name'=>'Kids BAPE Denim Jeans','price'=>4095,'image'=>asset('images/kjeans3.png')],
            ['id'=>108,'name'=>'Kids 1st Camo Baker Jeans','price'=>2955,'image'=>asset('images/kjeans4.png')],
            ['id'=>109,'name'=>'Kids 1st Camo Patch Print Joggers','price'=>5266,'image'=>asset('images/kjoggers1.png')],
            ['id'=>110,'name'=>'Kids Banana Milo Balloon Joggers','price'=>3956,'image'=>asset('images/kjoggers2.png')],
            ['id'=>111,'name'=>'Kids B Patch Jogger','price'=>4095,'image'=>asset('images/kjoggers3.png')],
            ['id'=>112,'name'=>'Kids Milo Face Jogger','price'=>2955,'image'=>asset('images/kjoggers4.png')],
            ['id'=>113,'name'=>'Kids Super Black Short','price'=>5266,'image'=>asset('images/kshorts1.png')],
            ['id'=>114,'name'=>'Kids Milo Face 10 Oz Stretch Denim Short','price'=>3956,'image'=>asset('images/kshorts2.png')],
            ['id'=>115,'name'=>'Kids 1st Camo Shark Beach Short','price'=>4095,'image'=>asset('images/kshorts3.png')],
            ['id'=>116,'name'=>'Kids Milo Assorted Climbing Short','price'=>2955,'image'=>asset('images/kshorts4.png')],
            ['id'=>117,'name'=>'Football Bear Backpack Bag','price'=>5266,'image'=>asset('images/kbags1.png')],
            ['id'=>118,'name'=>'Bluey Backpack Bag','price'=>3956,'image'=>asset('images/kbags2.png')],
            ['id'=>119,'name'=>'Treehouse Phineas Mini Backpack Bag','price'=>4095,'image'=>asset('images/kbags3.png')],
            ['id'=>120,'name'=>'Aviator Mouse Backpack Bag','price'=>2955,'image'=>asset('images/kbags4.png')],
            ['id'=>121,'name'=>'Double Doc Socks','price'=>5266,'image'=>asset('images/ksocks1.png')],
            ['id'=>122,'name'=>'Fur Organic Cotton Socks','price'=>3956,'image'=>asset('images/ksocks2.png')],
            ['id'=>123,'name'=>'Soundwaves Socks','price'=>4095,'image'=>asset('images/ksocks3.png')],
            ['id'=>124,'name'=>'Frill Cotton Blend Socks','price'=>2955,'image'=>asset('images/ksocks4.png')],
            ['id'=>125,'name'=>'Funko Pop Animation One Piece Toy','price'=>999,'image'=>asset('images/ktoy1.png')],
            ['id'=>126,'name'=>'Buzz Bee Air Armory Blaster Toy','price'=>459,'image'=>asset('images/ktoy2.png')],
            ['id'=>127,'name'=>'Police Patrol Kiddie Ride-On Toy','price'=>895,'image'=>asset('images/ktoy3.png')],
            ['id'=>128,'name'=>'Barbie Baby Doctor Careers Toy','price'=>399,'image'=>asset('images/ktoy4.png')],
        ];

        $results = [];

        // 🧩 Debug: Show what query we received
        \Log::info('Search query: ' . $query);

        if (!empty($query)) {
            foreach ($products as $product) {
                // Debug each comparison
                \Log::info('Checking: ' . strtolower($product['name']));
                if (str_contains(strtolower($product['name']), $query)) {
                    $results[] = $product;
                }
            }
        }

        // 🧩 Debug result count
        \Log::info('Matched products: ' . count($results));

        return view('search', [
            'query' => $query,
            'results' => $results
        ]);
    }
}
