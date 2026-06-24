<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Deshabilitar FK checks para limpiar
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Producto::truncate();
        Categoria::truncate();
        User::truncate();
        Rol::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Insertar Roles
        Rol::create(['id' => 1, 'nombre_rol' => 'Admin', 'descripcion' => 'Administrador del sistema']);
        Rol::create(['id' => 2, 'nombre_rol' => 'Cliente', 'descripcion' => 'Usuario final']);
        Rol::create(['id' => 3, 'nombre_rol' => 'Cajero', 'descripcion' => 'Usuario responsalbe de la caja']);

        // 2. Insertar Usuarios de prueba
        User::create([
            'name'     => 'Admin Truxup',
            'email'    => 'admin@truxup.com',
            'password' => Hash::make('admin123'),
            'rol_id'   => 1,
            'dni'      => '00000000',
            'telefono' => '999888777',
        ]);

        User::create([
            'name'            => 'Juan Perez',
            'email'           => 'cliente@truxup.com',
            'password'        => Hash::make('cliente123'),
            'rol_id'          => 2,
            'dni'             => '12345678',
            'telefono'        => '945123456',
            'fecha_nacimiento' => '1990-05-15',
            'sexo'            => 'masculino',
        ]);
        User::create([
            'name'            => 'Jose Perez',
            'email'           => 'cajero@truxup.com',
            'password'        => Hash::make('cajero123'),
            'rol_id'          => 3,
            'dni'             => '12345698',
            'telefono'        => '945123856',
            'fecha_nacimiento' => '1990-05-15',
            'sexo'            => 'masculino',
        ]);

        // 3. Insertar Categorías (con slug auto-generado por el modelo)
        $categorias = [
            ['id' => 1,  'nombre' => 'Ropa'],
            ['id' => 2,  'nombre' => 'Electrónica'],
            ['id' => 3,  'nombre' => 'Computadoras y Laptops'],
            ['id' => 4,  'nombre' => 'Accesorios de Cómputo'],
            ['id' => 5,  'nombre' => 'Periféricos'],
            ['id' => 6,  'nombre' => 'Telefonía'],
            ['id' => 7,  'nombre' => 'Hogar y Oficina'],
            ['id' => 8,  'nombre' => 'Audio y Sonido'],
            ['id' => 9,  'nombre' => 'Gaming'],
            ['id' => 10, 'nombre' => 'Accesorios Personales'],
        ];

        foreach ($categorias as $cat) {
            Categoria::create([
                'id'     => $cat['id'],
                'nombre' => $cat['nombre'],
                'slug'   => Str::slug($cat['nombre']),
                'estado' => 1,
            ]);
        }

        // 4. Insertar Productos
        // Formato: [id, nombre, descripcion, precio, categoria_id, imagen, rating, stock]
        $productos = [
            // Ropa
            [1,  'Nike Sportswear Club T-Shirt',       'Cómoda camiseta de algodón con diseño clásico.',              29.99,   1, 'nike-polo-club.png',              4.8, 50],
            [2,  'Adidas Essentials Hoodie',           'Sudadera con capucha y logo clásico bordado.',                54.99,   1, 'adidas-hoodie-essentials.png',    4.9, 50],
            [3,  'Levis 501 Original Jeans',           'Pantalones de mezclilla icónicos de corte recto.',            79.99,   1, 'levis-501-jeans.png',             4.7, 50],
            [4,  'Puma Training Pants',                'Pantalones deportivos ligeros para entrenamiento.',           44.99,   1, 'puma-training-pants.png',         4.6, 50],
            [5,  'Under Armour Sportstyle T-Shirt',    'Camiseta técnica con secado rápido.',                         34.99,   1, 'underarmour-sportstyle.png',      4.7, 50],

            [71, 'Farrah Mid-Rise Flared Jeans',       'Jeans acampanados de tiro medio con lavado vintage.',         89.99,   1, 'farrah-flared-jeans.png',         4.8, 50],
            [72, 'Champion Reverse Weave Hoodie',      'Sudadera con capucha y logo bordado en el pecho.',            59.99,   1, 'champion-reverse-hoodie.png',     4.9, 50],
            [73, 'Vans Classic Slip-On Shoes',         'Zapatillas sin cordones con diseño icónico de cuadros.',      49.99,   1, 'vans-slip-on.png',                4.7, 50],
            [74, 'Columbia Silver Ridge',              'Pantalones convertibles para actividades al aire libre.',     69.99,   1, 'columbia-convertible-pants.png',  4.6, 50],
            [75, 'North Face Glacier Full Zip Fleece', 'Chaqueta polar con cremallera completa para clima frío.',     89.99,   1, 'tnf-glacier-fleece.png',          4.8, 50],
            [76, 'Patagonia P-6 Logo Responsibili-Tee','Camiseta de algodón orgánico con logo clásico.',              39.99,   1, 'patagonia-responsibili-tee.png',  4.9, 50],
            [77, 'Adidas Originals Trefoil Hoodie',    'Sudadera con capucha y logo de trébol bordado.',              64.99,   1, 'adidas-trefoil-hoodie.png',       4.8, 50],
            [78, 'Nike Air Max 270 React',             'Zapatillas deportivas con amortiguación Air Max.',            149.99,  1, 'nike-airmax-270.png',             4.9, 50],
            [79, 'Levis Trucker Jacket',               'Chaqueta de mezclilla clásica con botones metálicos.',        119.99,  1, 'levis-trucker-jacket.png',        4.7, 50],
            [80, 'Puma Future Rider Sneakers',         'Zapatillas retro con diseño colorido y suela gruesa.',        89.99,   1, 'puma-future-rider.png',           4.8, 50],
            [81, 'Columbia Watertight',                'Chaqueta impermeable para actividades al aire libre.',        59.99,   1, 'columbia-watertight.png',         4.6, 50],
            [82, 'North Face Denali 2 Jacket',         'Chaqueta polar con refuerzos para clima frío.',               199.99,  1, 'tnf-denali-jacket.png',           4.9, 50],
            [83, 'Patagonia Better Sweater',           'Chaqueta de punto con cremallera completa y forro polar.',    139.99,  1, 'patagonia-better-sweater.png',    4.8, 50],
            [84, 'Adidas Ultraboost Shoes',            'Zapatillas de running con amortiguación Boost.',              179.99,  1, 'adidas-ultraboost.png',           4.9, 50],
            [85, 'Nike Dri-FIT Legend T-Shirt',        'Camiseta técnica con tecnología Dri-FIT',                     49.99,   1, 'nike-dri-fit-legend.png',         4.7, 50],
            [86, 'Levis 721 High Rise Skinny Jeans',   'Jeans de tiro alto con ajuste ceñido.',                       89.99,   1, 'levis-721-skinny.png',            4.8, 50],
            [87, 'Puma Cali Sport Sneakers',           'Zapatillas deportivas con diseño inspirado en California.',   79.99,   1, 'puma-cali-sport.png',             4.7, 50],
            [88, 'Columbia Silver Ridge Lite Shirt',   'Camiseta ligera para actividades al aire libre.',             69.99,   1, 'columbia-silver-ridge-lite.png',  4.6, 50],
            [89, 'North Face Apex Bionic Jacket',      'Chaqueta softshell para clima frío.',                         149.99,  1, 'tnf-apex-bionic.png',             4.8, 50],
            [90, 'Patagonia R1 Fleece Pullover',       'Sudadera polar ligera y transpirable',                        129.99,  1, 'patagonia-r1-pullover.png',       4.9, 50],

            // Electrónica
            [6,  'Samsung Smart TV 55" Crystal UHD',   'Televisor 4K Crystal UHD con HDR.',                           499.99,  2, 'samsung-tv-55-crystal.png',       4.8, 50],
            [7,  'Xiaomi Mi Smart Band 8',             'Monitor de actividad física con pantalla AMOLED.',            39.99,   2, 'xiaomi-band-8.png',               4.5, 50],
            [8,  'Apple Watch Series 9',               'Smartwatch avanzado con monitoreo de salud.',                 399.99,  2, 'apple-watch-series9.png',         4.9, 50],
            [9,  'GoPro Hero 12 Black',                'Cámara de acción 5.3K resistente al agua.',                   599.99,  2, 'gopro-hero12.png',                4.8, 50],
            [10, 'Epson PowerLite Projector',          'Proyector 3LCD con brillo de 3300 lúmenes.',                  799.99,  2, 'epson-projector.png',             4.7, 50],

            [91, 'Sony Bravia XR A80K OLED TV',        'Televisor OLED 4K con procesador cognitivo XR.',             1499.99, 2, 'sony-bravia-a80k.png',             4.9, 50],
            [92, 'Xiaomi Mi Electric Scooter Pro 2',   'Patinete eléctrico con autonomía de hasta 45 km.',           499.99,  2, 'xiaomi-scooter-pro2.png',          4.7, 50],
            [93, 'Apple AirPods Pro (2nd Gen)',        'Auriculares inalámbricos con cancelación de ruido.',         249.99,  2, 'airpods-pro-2nd-gen.png',          4.8, 50],
            [94, 'GoPro Max 360 Camera',               'Cámara de acción con grabación en 360 grados.',              699.99,  2, 'gopro-max.png',                    4.8, 50],
            [95, 'SmartWatch Samsung Galaxy Watch 5',  'Reloj inteligente con monitoreo de salud y fitness.',        279.99,  2, 'samsung-watch5.png',               4.7, 50],
            [96, 'Sony WH-1000XM4 Headphones',         'Auriculares con cancelación de ruido líder.',                349.99,  2, 'sony-xm4.png',                     4.9, 50],
            [97, 'JBL Charge 5 Speaker',               'Altavoz portátil resistente al agua IP67.',                  149.99,  2, 'jbl-charge5.png',                  4.7, 50],
            [98, 'Bose SoundLink Color II',            'Altavoz Bluetooth compacto de alta calidad.',                129.99,  2, 'bose-color-ii.png',                4.8, 50],
            [99, 'Audio-Technica ATH-M50x Headphones', 'Auriculares profesionales para monitoreo de audio.',         149.99,  2, 'ath-m50x.png',                     4.8, 50],
            [100,'Focusrite Scarlett Solo',            'Interfaz de audio USB de alta fidelidad.',                   109.99,  2, 'focusrite-solo.png',               4.7, 50],
            [101,'Sony Alpha a6400 Mirrorless Camera', 'Cámara sin espejo con enfoque automático rápido.',           899.99,  2, 'sony-alpha-a6400.png',             4.9, 50],
            [102,'Xiaomi Mi Air Purifier 3H',          'Purificador de aire inteligente con control por app.',       199.99,  2, 'xiaomi-air-purifier.png',          4.7, 50],
            [103,'Apple iPad Air (5th Gen)',           'Tablet con chip M1 y pantalla Liquid Retina.',               599.99,  2, 'ipad-air-5th-gen.png',             4.8, 50],
            [104,'GoPro Hero9 Black',                  'Cámara de acción 5K y estabilización HyperSmooth.',          399.99,  2, 'gopro-hero9.png',                  4.8, 50],
            [105,'Xiaomi Mi Smart Home Security Camera','Cámara de seguridad inteligente con visión nocturna.',      49.99,   2, 'xiaomi-security-camera.png',       4.6, 50],
            [106,'Sony SRS-XB43 Speaker',              'Altavoz Bluetooth con sonido EXTRA BASS.',                   199.99,  2, 'sony-srs-xb43.png',                4.7, 50],
            [107,'JBL PartyBox 1000 Speaker',          'Altavoz para fiestas con iluminación de 1100W.',             999.99,  2, 'jbl-partybox-1000.png',            4.8, 50],
            [108,'Bose QuietComfort Earbuds',          'Auriculares inalámbricos con cancelación de ruido.',         279.99,  2, 'bose-qc-earbuds.png',              4.8, 50],
            [109,'Audio-Technica AT2035 Microphone',   'Micrófono condenser para grabación de estudio.',             149.99,  2, 'at2035-mic.png',                   4.7, 50],
            [110,'LG OLED55C1PUB TV',                  'Televisor OLED 4K con procesador 9 Gen 4 AI.',               1299.99, 2, 'lg-oled55c1.png',                  4.9, 50],

            // Computadoras y Laptops
            [11, 'HP Pavilion 15 Laptop',              'Laptop potente con procesador Ryzen 7.',                      549.99,  3, 'hp-pavilion-15.png',              4.6, 50],
            [12, 'Lenovo IdeaPad 3',                   'Laptop ideal para estudiantes y oficina.',                    449.99,  3, 'lenovo-ideapad-3.png',            4.5, 50],
            [13, 'Dell Inspiron 15 3000',              'Laptop confiable con procesador Intel Core i5.',              399.99,  3, 'dell-inspiron-15.png',            4.6, 50],
            [14, 'Apple MacBook Air M1',               'Chip M1 con rendimiento revolucionario.',                     999.99,  3, 'macbook-air-m1.png',              4.9, 50],
            [15, 'ASUS ROG Strix G15',                 'Laptop gamer de alto rendimiento.',                           1499.99, 3, 'asus-rog-g15.png',                4.8, 50],

            [111, 'HP Spectre x360 14',                'Laptop convertible con pantalla táctil OLED.',                1299.99, 3, 'hp-spectre-x360.png',             4.8, 50],
            [112, 'Lenovo ThinkPad X1 Carbon Gen 9',   'Laptop empresarial ultraligera y resistente.',                1599.99, 3, 'lenovo-x1-carbon.png',            4.9, 50],
            [113, 'Dell XPS 13',                       'Laptop premium con pantalla InfinityEdge.',                   1199.99, 3, 'dell-xps-13.png',                 4.8, 50],
            [114, 'Apple MacBook Pro M1 Pro',          'Laptop profesional con chip M1 Pro y pantalla Liquid.',       1999.99, 3, 'macbook-pro-m1-pro.png',          4.9, 50],
            [115, 'ASUS ZenBook Duo 14',               'Laptop con pantalla secundaria ScreenPad Plus.',              1499.99, 3, 'asus-zenbook-duo.png',            4.7, 50],
            [116, 'HP Omen 15',                        'Laptop gamer con pantalla de 144Hz y procesador Ryzen 7.',    1399.99, 3, 'hp-omen-15.png',                  4.8, 50],
            [117, 'Lenovo Legion 5',                   'Laptop gaming con tarjeta gráfica NVIDIA GeForce RTX.',       1599.99, 3, 'lenovo-legion-5.png',             4.8, 50],
            [118, 'Dell G5 15 SE',                     'Laptop gamer con procesador AMD Ryzen y gráficos Radeon.',    1299.99, 3, 'dell-g5-15-se.png',               4.7, 50],
            [119, 'Apple MacBook Air M2',              'Nueva generación del MacBook Air con chip M2.',               1199.99, 3, 'macbook-air-m2.png',              4.9, 50],
            [120, 'ASUS ROG Zephyrus G14',             'Laptop gamer ultraligera con pantalla de 120Hz.',             1499.99, 3, 'asus-zephyrus-g14.png',           4.8, 50],
            [121, 'HP Elite Dragonfly',                'Laptop empresarial convertible con diseño premium.',          1799.99, 3, 'hp-elite-dragonfly.png',          4.8, 50],
            [122, 'Lenovo Yoga 9i',                    'Laptop convertible con pantalla táctil.',                     1599.99, 3, 'lenovo-yoga-9i.png',              4.7, 50],
            [123, 'Dell Latitude 7420',                'Laptop empresarial con diseño duradero.',                     1499.99, 3, 'dell-latitude-7420.png',          4.8, 50],
            [124, 'Apple MacBook Pro M1 Max',          'Laptop profesional con chip M1 Max y rendimiento extremo.',   2499.99, 3, 'macbook-pro-m1-max.png',          4.9, 50],
            [125, 'ASUS ProArt StudioBook Pro 16',     'Laptop para profesionales con pantalla de 16 pulgadas.',      1999.99, 3, 'asus-studiobook-pro.png',         4.8, 50],
            [126, 'HP ZBook Create G7',                'Laptop para streamers con gráficos NVIDIA Quadro.',           2199.99, 3, 'hp-zbook-create.png',             4.8, 50],
            [127, 'Lenovo ThinkPad P15 Gen 2',         'Laptop workstation con potencia de nivel profesional.',       2499.99, 3, 'lenovo-p15-gen2.png',             4.9, 50],
            [128, 'Dell Precision 7550',               'Laptop workstation con opciones de gráficos NVIDIA RTX.',     2699.99, 3, 'dell-precision-7550.png',         4.8, 50],
            [129, 'Apple Mac Pro (2023)',              'Estación de trabajo de escritorio.',                          5999.99, 3, 'mac-pro-2023.png',                4.9, 50],
            [130, 'ASUS ROG Strix Scar 17',            'Laptop gamer con pantalla de 17 pulgadas.',                   2499.99, 3, 'asus-scar-17.png',                4.8, 50],

            // Accesorios de Cómputo
            [16, 'Targus Laptop Backpack',             'Mochila resistente para laptops de hasta 15.6".',             59.99,   4, 'targus-backpack.png',             4.7, 50],
            [17, 'Cooler Master Laptop Cooling Pad',   'Base enfriadora silenciosa con ventilador grande.',           49.99,   4, 'coolermaster-coolingpad.png',     4.5, 50],
            [18, 'Anker USB-C Hub 7 in 1',             'Hub con HDMI, USB-A y lector de tarjetas.',                   39.99,   4, 'anker-usb-c-hub.png',             4.6, 50],
            [19, 'Logitech Laptop Stand',              'Soporte ergonómico ajustable de aluminio.',                   29.99,   4, 'logitech-stand.png',              4.7, 50],
            [20, 'HP Laptop Charger 65W',              'Cargador original compatible con HP.',                        34.99,   4, 'hp-charger-65w.png',              4.6, 50],

            [131, 'Targus CityLite Pro Backpack',      'Mochila urbana con compartimento para laptop.',               79.99,   4, 'targus-citylite.png',             4.8, 50],
            [132, 'Cooler Master NotePal X3',          'Base enfriadora con ventilador RGB y diseño ergonómico.',     69.99,   4, 'coolermaster-x3.png',             4.7, 50],
            [133, 'Anker PowerExpand Elite',           'Docking station con múltiples puertos y carga rápida.',       299.99,  4, 'anker-thunderbolt-dock.png',      4.8, 50],
            [134, 'Logitech Ergo K860 Keyboard',       'Teclado ergonómico dividido para mayor comodidad.',           129.99,  4, 'logitech-ergo-k860.png',          4.9, 50],
            [135, 'HP USB-C Universal Dock G5',        'Docking station universal para múltiples monitores.',         199.99,  4, 'hp-universal-dock.png',           4.7, 50],
            [136, 'Targus Drifter II Backpack',        'Mochila con compartimento para laptop de hasta 17".',         89.99,   4, 'targus-drifter.png',              4.8, 50],
            [137, 'Cooler Master MasterAccessory',     'Base enfriadora con ventiladores duales y diseño ajustable.', 59.99,   4, 'coolermaster-masteraccessory.png',4.7, 50],
            [138, 'Anker PowerPort Atom III',          'Cargador compacto con tecnología PowerIQ para carga rápida.', 49.99,   4, 'anker-atom-iii.png',              4.6, 50],
            [139, 'Logitech MX Keys Keyboard',         'Teclado inalámbrico avanzado con retroiluminación.',          99.99,   4, 'logitech-mx-keys.png',            4.8, 50],
            [140, 'HP Thunderbolt Dock 120W G2',       'Docking station para múltiples monitores.',                   1199.99, 4, 'hp-thunderbolt-dock.png',         4.8, 50],
            [141, 'Targus Cypress EcoSmart Backpack',  'Mochila ecológica con compartimento para laptop".',           279.99,  4, 'targus-cypress.png',              4.7, 50],
            [142, 'Cooler Master NotePal U3 Plus',     'Base enfriadora con ventilador y diseño ergonómico.',         151.99,  4, 'coolermaster-u3plus.png',         4.6, 50],
            [143, 'Anker PowerPort III Nano Charger',  'Cargador ultra compacto con tecnología PowerIQ.',             79.99,   4, 'anker-nano-iii.png',              4.6, 50],
            [144, 'Logitech MX Anywhere 3 Mouse',      'Ratón inalámbrico compacto para productividad.',              319.99,  4, 'logitech-mx-anywhere3.png',       4.8, 50],
            [145, 'Puma Laptop Sleeve',                'Funda protectora para laptop con diseño elegante.',           119.99,  4, 'puma-laptop-sleeve.png',          4.7, 50],
            [146, 'Targus Newport Backpack',           'Mochila resistente con compartimento para laptop".',          319.99,  4, 'targus-newport.png',              4.8, 50],
            [147, 'Ultron Laptop Cooling Stand',       'Base enfriadora con ventiladores duales y diseño ajustable.', 239.99,  4, 'ultron-cooling-stand.png',        4.7, 50],
            [148, 'Anker PowerPort III Duo Charger',   'Cargador compacto con dos puertos USB-C y PowerIQ.',          239.99,  4, 'anker-duo-iii.png',               4.7, 50],
            [149, 'Logitech MX Master 3S Mouse',       'Ratón inalámbrico avanzado para productividad.',              439.99,  4, 'logitech-mx-master3s.png',        4.9, 50],
            [150, 'Dell WD19TB Thunderbolt Dock',      'Docking station para múltiples monitores.',                   1199.99, 4, 'dell-wd19tb.png',                 4.8, 50],

            // Periféricos
            [21, 'Logitech MX Master 3 Mouse',         'Ratón ergonómico avanzado para productividad.',               399.99,  5, 'logitech-mx-master3.png',         4.8, 50],
            [22, 'Redragon K552 Mechanical Keyboard',  'Teclado mecánico RGB compacto.',                              319.99,  5, 'redragon-k552.png',               4.7, 50],
            [23, 'HP 24mh Monitor',                    'Monitor FHD de 24 pulgadas con altavoces.',                   719.99,  5, 'hp-monitor-24mh.png',             4.8, 50],
            [24, 'Canon PIXMA G3110 Printer',          'Impresora con sistema de tanque de tinta.',                   999.99,  5, 'canon-g3110.png',                 4.6, 50],
            [25, 'Logitech C920 Webcam',               'Cámara web HD 1080p para streaming.',                         319.99,  5, 'logitech-c920.png',               4.8, 50],

            [51, 'Logitech K800',                      'Teclado inalámbrico retroiluminado.',                         319.99,  5,  '1778021734_logitech-k800.png',   4.5, 50],
            [52, 'Razer Basilisk V3 Pro',              'Ratón gaming inalámbrico con sensor Focus Pro 30K.',          599.99,  5,  'razer-basilisk-v3-pro.png',      4.9, 50],
            [53, 'Dell UltraSharp U2723QE',            'Monitor 4K de 27 pulgadas con panel IPS.',                    2399.99, 5,  'dell-ultrasharp-u2723qe.png',    4.8, 50],
            [54, 'Epson EcoTank ET-2850',              'Impresora multifunción con tanque de tinta recargable.',      4399.99, 5,  'epson-ecotank-et2850.png',       4.7, 50],
            [55, 'Microsoft LifeCam HD-3000',          'Cámara web HD para videollamadas y streaming.',               359.99,  5,  'microsoft-lifeCam-hd3000.png',   4.6, 50],
            [56, 'Logitech G Pro X Superlight',        'Ratón gaming inalámbrico ultraligero.',                       599.99,  5,  'logitech-g-pro-x-superlight.png',4.9, 50],
            [57, 'Corsair K95 RGB Platinum XT',        'Teclado mecánico para gaming con iluminación RGB.',           799.99,  5,  'corsair-k95-xt.png',             4.8, 50],
            [58, 'LG UltraFine 5K Monitor',            'Monitor para profesionales creativos.',                       5199.99, 5,  'lg-ultrafine-5k.png',            4.9, 50],
            [59, 'Brother HL-L2350DW Printer',         'Impresora láser monocromo inalámbrica.',                      479.99,  5,  'brother-hl-l2350dw.png',         4.7, 50],
            [60, 'Razer Kiyo Pro Webcam',              'Cámara web con sensor de luz para streaming.',                799.99,  5,  'razer-kiyo-pro.png',             4.8, 50],
            [61, 'Logitech G915 TKL',                  'Teclado mecánico inalámbrico Tenkeyless',                     999.99,  5,  'logitech-g915-tkl.png',          4.9, 50],
            [62, 'ASUS ProArt Display PA278CV',        'Monitor de 27 pulgadas con calibración de color.',            1999.99, 5,  'asus-proart-pa278cv.png',        4.8, 50],
            [63, 'HP Envy Inspire 7955e Printer',      'Impresora multifunción con tanque de tinta y Wi-Fi.',         599.99,  5,  'hp-envy-inspire-7955e.png',      4.7, 50],
            [64, 'Logitech StreamCam',                 'Cámara web con grabación en HD.',                             639.99,  5,  'logitech-streamcam.png',         4.8, 50],
            [65, 'Razer Huntsman V2 Analog',           'Teclado gaming con switches analógicos',                      919.99,  5,  'razer-huntsman-v2-analog.png',   4.9, 50],
            [66, 'Dell S2721DGF Monitor',              'Monitor gaming QHD de 27 pulgadas.',                          1599.99, 5,  'dell-s2721dgf.png',              4.8, 50],
            [67, 'Epson Expression Premium XP-7100',   'Impresora multifunción con tanque de tinta y Wi-Fi.',         799.99,  5,  'epson-xp7100.png',               4.7, 50],
            [68, 'Logitech C922 Pro Stream Webcam',    'Cámara web para streaming con grabación en HD.',              399.99,  5,  'logitech-c922.png',              4.6, 50],
            [69, 'Corsair K70 RGB MK.2',               'Teclado mecánico para gaming con iluminación RGB.',           639.99,  5,  'corsair-k70-mk2.png',            4.8, 50],
            [70, 'ASUS ROG Swift PG259QN',             'Monitor gaming de 24.5 pulgadas de 360Hz.',                   2799.99, 5,  'asus-pg259qn.png',               4.9, 50],

            // Telefonía
            [26, 'Samsung Galaxy S23',                 'Smartphone con cámara de 50MP y procesador SD 8 Gen 2.',      3599.99, 6, 'samsung-s23.png',                 4.8, 50],
            [27, 'iPhone 13',                          'Smartphone Apple con chip A15 Bionic.',                       3199.99, 6, 'iphone-13.png',                   4.9, 50],
            [28, 'Xiaomi Redmi Note 12',               'Smartphone con excelente relación calidad-precio.',           999.99,  6, 'redmi-note-12.png',               4.5, 50],
            [29, 'Anker PowerCore 10000 Power Bank',   'Batería externa compacta de alta velocidad.',                 99.99,   6, 'anker-powerbank.png',             4.7, 50],
            [30, 'JBL Tune 510BT Headphones',          'Auriculares inalámbricos con sonido Pure Bass.',              399.99,  6, 'jbl-510bt.png',                   4.6, 50],

            [151, 'Samsung Galaxy S23 Ultra',          'Smartphone con cámara de 200MP y pantalla Dynamic AMOLED.',   4799.99, 6, 'samsung-s23-ultra.png',           4.9, 50],
            [152, 'iPhone 13 Pro Max',                 'Smartphone Apple con chip A15 Bionic y pantalla ProMotion.',  4399.99, 6, 'iphone-13-pro-max.png',           4.9, 50],
            [153, 'Xiaomi Mi 11 Lite',                 'Smartphone delgado con pantalla AMOLED.',                     1199.99, 6, 'mi-11-lite.png',                  4.6, 50],
            [154, 'Anker PowerCore 20000 Power Bank',  'Batería externa de alta capacidad con carga rápida.',         199.99,  6, 'anker-powercore-20000.png',       4.8, 50],
            [155, 'JBL Live 650BTNC Headphones',       'Auriculares inalámbricos con cancelación de ruido activa.',   599.99,  6, 'jbl-live-650btnc.png',            4.7, 50],
            [156, 'Samsung Galaxy Z Flip3',            'Smartphone plegable con diseño compacto.',                    3999.99, 6, 'samsung-z-flip3.png',             4.8, 50],
            [157, 'iPhone SE 2022',                    'Smartphone Apple compacto con chip A15 Bionic.',              1719.99, 6, 'iphone-se-2022.png',              4.7, 50],
            [158, 'Xiaomi Poco X3 Pro',                'Smartphone gaming con procesador Snapdragon 860.',            1199.99, 6, 'poco-x3-pro.png',                 4.5, 50],
            [159, 'Xiaomi Mi 11T Pro',                 'Smartphone con cámara de 108MP y carga rápida de 120W.',      1999.99, 6, 'mi-11t-pro.png',                  4.7, 50],
            [160, 'Motorola Moto G Power 2022',        'Smartphone con batería de larga duración y pantalla de 6.5".',999.99,  6, 'moto-g-power-2022.png',           4.6, 50],
            [161, 'Samsung Galaxy A52s',               'Smartphone con pantalla Super AMOLED y cámara de 64MP.',      1599.99, 6, 'samsung-a52s.png',                4.6, 50],
            [162, 'iPhone 14 Pro Max',                 'Smartphone Apple con chip A16 Bionic y pantalla ProMotion.',  4399.99, 6, 'iphone-14-pro-max.png',           4.9, 50],
            [163, 'Xiaomi Redmi Note 11 Pro',          'Smartphone con cámara de 108MP y carga rápida de 67W.',       1399.99, 6, 'redmi-note-11-pro.png',           4.7, 50],
            [164, 'Anker PowerCore III Elite',         'Batería externa de alta capacidad con carga rápida de 60W.',  399.99,  6, 'anker-powercore-iii-elite.png',   4.8, 50],
            [165, 'JBL Club Pro+ TWS Earbuds',         'Auriculares inalámbricos profesional y cancelación de ruido.',799.99,  6, 'jbl-club-pro-plus.png',           4.8, 50],
            [166, 'Samsung Galaxy S21 FE',             'Smartphone con cámara de alta calidad y pantalla AMOLED.',    2799.99, 6, 'samsung-s21-fe.png',              4.7, 50],
            [167, 'iPhone XR',                         'Smartphone Apple con chip A12 Bionic y pantalla Liquid.',     1999.99, 6, 'iphone-xr.png',                   4.7, 50],
            [168, 'Xiaomi Mi Mix Fold',                'Smartphone plegable con pantalla AMOLED de gran tamaño.',     7199.99, 6, 'mi-mix-fold.png',                 4.8, 50],
            [169, 'Motorola Edge 30 Pro',              'Smartphone con cámara de 50MP y carga rápida de 68W.',        2799.99, 6, 'motorola-edge-30-pro.png',        4.7, 50],
            [170, 'iPhone 15 Pro Black Titanium',      'Smartphone Apple con chip A17 Pro y diseño de titanio.',      3199.99, 6, 'iphone-15-pro.png',               4.9, 50],

            // Hogar y Oficina
            [31, 'IKEA Linnmon Desk',                  'Escritorio simple y funcional.',                              599.99,  7, 'ikea-linnmon-desk.png',           4.7, 50],
            [32, 'IKEA Markus Office Chair',           'Silla ergonómica aprobada para oficina.',                     399.99,  7, 'ikea-markus-chair.png',           4.8, 50],
            [33, 'Philips LED Desk Lamp',              'Lámpara de escritorio con luz ajustable.',                    179.99,  7, 'philips-lamp.png',                4.5, 50],
            [34, 'Amazon Basics File Organizer',       'Organizador de escritorio de metal.',                         79.99,   7, 'file-organizer.png',              4.6, 50],
            [35, 'Fellowes Paper Shredder',            'Destructora de papel de corte cruzado.',                      359.99,  7, 'paper-shredder.png',              4.7, 50],

            [171, 'Levoit Core 300 Air Purifier',      'Purificador de aire compacto y silencioso.',                  129.99, 7, 'levoit-core-300.png',              4.7, 50],
            [172, 'Eero 6 Mesh WiFi Router',           'Sistema WiFi en malla.',                                      199.99, 7, 'eero-6-router.png',                4.6, 50],
            [173, 'Dyson V8 Cordless Vacuum',          'Aspiradora inalámbrica con batería duradera.',                299.99, 7, 'dyson-v8.png',                     4.8, 50],
            [174, 'Philips Hue White and Color',       'Kit inicial de luces inteligentes con control por app.',      179.99, 7, 'philips-hue-starter.png',          4.8, 50],
            [175, 'Seville Classics 3-Tier',           'Carrito multiusos con ruedas, ideal para oficina y cocina.',  89.99,  7, 'seville-utility-cart.png',         4.5, 50],
            [176, 'Furinno Simple Compact Desk',       'Escritorio compacto ideal para espacios pequeños.',           69.99,  7, 'furinno-compact-desk.png',         4.4, 50],
            [177, 'Bamboo Monitor Stand with Drawer',  'Elevador para monitor con cajón organizador de bambú.',       39.99,  7, 'bamboo-monitor-stand.png',         4.6, 50],
            [178, 'Mr. Coffee 12-Cup Coffee Maker',    'Cafetera de goteo con jarra térmica.',                        49.99,  7, 'mrcoffee-12cup.png',               4.5, 50],
            [179, 'Post-it Super Sticky Notes',        'Notas adhesivas extra fuertes para tableros y paredes.',      12.99,  7, 'postit-super-sticky.png',          4.6, 50],
            [180, 'Anker PowerPort Strip 6',           'Regleta con protección contra sobretensiones y 6 salidas.',   29.99,  7, 'anker-powerport-strip6.png',       4.7, 50],
            [181, 'HON 2-Drawer File Cabinet',         'Archivador metálico de 2 cajones con llaves de seguridad.',   149.99, 7, 'hon-file-cabinet-2.png',           4.6, 50],
            [182, 'Kasa Smart Plug by TP-Link',        'Enchufe inteligente con control por app y programaciones.',   24.99,  7, 'tp-link-kasa-plug.png',            4.7, 50],
            [183, 'IKEA LACK Side Table',              'Mesa auxiliar minimalista y ligera para sala u oficina.',     29.99,  7, 'ikea-lack-side-table.png',         4.5, 50],
            [184, 'Gaiam Balance Ball Chair',          'Silla bola para postura activa y comodidad.',                 119.99, 7, 'gaiam-balance-ball-chair.png',     4.4, 50],
            [185, 'Leather Desk Pad',                  'Protector de escritorio en cuero sintético.',                 34.99,  7, 'leather-desk-pad.png',             4.6, 50],
            [186, 'Nanoleaf Canvas Smarter Kit',       'Paneles de luz táctiles y personalizables para ambiente.',    199.99, 7, 'nanoleaf-canvas.png',              4.8, 50],
            [187, 'Bamboo Desk Organizer',             'Organizador de escritorio con compartimentos.',               19.99,  7, 'bamboo-desk-organizer.png',        4.5, 50],
            [188, 'Herman Miller Aeron Chair',         'Silla ergonómica de alto rendimiento.',                       999.99, 7, 'hermanmiller-aeron.png',           4.9, 50],
            [189, 'Edison Bulb String Lights',         'Luces tipo Edison para ambientación interior y exterior.',    24.99,  7, 'edison-string-lights.png',         4.6, 50],
            [190, 'Seagate Portable 2TB External HDD', 'Disco duro externo portátil.',                                 79.99, 7, 'seagate-2tb-portable.png',         4.7, 50],

            // Audio y Sonido
            [36, 'Sony WH-1000XM5 Headphones',         'Auriculares con cancelación de ruido líder.',                 1399.99, 8, 'sony-xm5.png',                    4.9, 50],
            [37, 'JBL Flip 6 Speaker',                 'Altavoz portátil resistente al agua IPX7.',                   519.99,  8, 'jbl-flip6.png',                   4.7, 50],
            [38, 'Bose SoundLink Revolve',             'Altavoz Bluetooth con sonido de 360 grados.',                 1199.99, 8, 'bose-revolve.png',                4.9, 50],
            [39, 'Audio-Technica AT2020 Microphone',   'Micrófono condenser para grabación.',                         399.99,  8, 'at2020-mic.png',                  4.8, 50],
            [40, 'Focusrite Scarlett 2i2',             'Interfaz de audio USB de alta fidelidad.',                    679.99,  8, 'focusrite-2i2.png',               4.7, 50],

            [191, 'Sonos Arc',                          'Barra de sonido premium con formato Dolby Atmos.',           899.99,  8, 'sonos-arc.png',                   4.9, 50],
            [192, 'Bose Smart Soundbar 700',            'Barra de sonido con asistente integrado y diálogo claro.',   699.99,  8, 'bose-soundbar-700.png',           4.8, 50],
            [193, 'Yamaha RX-V6A Receiver',             'Receptor AV 7.2 con soporte 4K y múltiples entradas HDMI.',  799.99,  8, 'yamaha-rx-v6a.png',               4.7, 50],
            [194, 'JBL PartyBox 310',                   'Altavoz portátil de alto rendimiento para fiestas.',         449.99,  8, 'jbl-partybox-310.png',            4.6, 50],
            [195, 'Shure SM7B',                         'Micrófono dinámico profesional para voz y podcasting.',      399.99,  8, 'shure-sm7b.png',                  4.9, 50],
            [196, 'Audio-Technica AT-LP120X',           'Tocadiscos de tracción directa con preamplificador.',        249.99,  8, 'at-lp120x.png',                   4.6, 50],
            [197, 'Pro-Ject Debut Carbon',              'Tocadiscos de alta fidelidad con brazo de carbono.',         399.99,  8, 'project-debut-carbon.png',        4.8, 50],
            [198, 'iFi Zen DAC',                        'DAC y amplificador portátil para audio de alta resolución.', 129.99,  8, 'ifi-zen-dac.png',                 4.7, 50],
            [199, 'KRK Rokit 5 G4',                     'Monitor de estudio activo de 5" con respuesta precisa.',     179.99,  8, 'krk-rokit-5-g4.png',              4.7, 50],
            [200, 'JBL 10" Subwoofer',                  'Subwoofer para sistema doméstico con graves potentes.',      299.99,  8, 'jbl-10-subwoofer.png',            4.6, 50],
            [201, 'Klipsch Reference Bookshelf',        'Altavoces de estantería con sonido dinámico y detallado.',   249.99,  8, 'klipsch-bookshelf.png',           4.8, 50],
            [202, 'Marantz PM6007',                     'Amplificador integrado para audiófilos con entrada phono.',  699.99,  8, 'marantz-pm6007.png',              4.8, 50],
            [203, 'Pioneer DJ 2-Channel Mixer',         'Mixer compacto para DJs con control intuitivo.',             499.99,  8, 'pioneer-dj-mixer.png',            4.6, 50],
            [204, 'Karaoke HOME System',                'Sistema de karaoke con micrófonos inalámbricos incluidos.',  179.99,  8, 'karaoke-home-system.png',         4.5, 50],
            [205, 'Sound Absorbing Panels (6-pack)',    'Paneles acústicos para mejorar la sala de grabación.',       89.99,   8, 'acoustic-panels-6pack.png',       4.4, 50],
            [206, 'Vinyl Record Cleaning Kit',          'Kit de limpieza para vinilos, incluye cepillo y líquido.',   29.99,   8, 'vinyl-cleaning-kit.png',          4.6, 50],
            [207, 'Denon DHT-S216 Soundbar',            'Soundbar con subwoofer integrado y Bluetooth.',              249.99,  8, 'denon-dht-s216.png',              4.5, 50],
            [208, 'Sony STR-DH790 Receiver',            'Receptor AV 7.2 con soporte HDCP 2.2 y sonido envolvente.',  399.99,  8, 'sony-str-dh790.png',              4.6, 50],
            [209, 'Anker Soundcore Motion+',            'Altavoz Bluetooth con sonido Hi-Res y buena autonomía.',     129.99,  8, 'anker-soundcore-motionplus.png',  4.7, 50],
            [210, 'Beyerdynamic DT 770 Pro',            'Auriculares cerrados de estudio.',                           149.99,  8, 'beyerdynamic-dt770-pro.png',      4.8, 50],

            // Gaming
            [41, 'Razer DeathAdder V2',                 'Ratón ergonómico para gaming con agarre cómodo.',            279.99,  9, 'razer-deathadder-v2.png',         4.8, 50],
            [42, 'HyperX Alloy FPS Pro Keyboard',       'Teclado mecánico Tenkeyless con iluminación RGB.',           399.99,  9, 'hyperx-fps-pro.png',              4.8, 50],
            [43, 'Secretlab Titan Gaming Chair',        'Silla gamer premium ajustable con soporte lumbar.',          1599.99, 9, 'secretlab-titan.png',             4.7, 50],
            [44, 'ASUS TUF Gaming Monitor',             'Monitor gaming 144Hz 1ms con colores vibrantes.',            1399.99, 9, 'asus-tuf-monitor.png',            4.9, 50],
            [45, 'Sony DualSense Controller',           'Control para PS5 con retroalimentación háptica.',            299.99,  9, 'dualsense-controller.png',        4.8, 50],

            [211, 'SteelSeries Apex Pro TKL',            'Teclado mecánico con switches ajustables para gaming.',     229.99,  9, 'steelseries-apex-pro-tkl.png',    4.8, 50],
            [212, 'Glorious Model O Wireless',           'Ratón ultraligero inalámbrico con sensor.',                 149.99,  9, 'glorious-model-o-wireless.png',   4.8, 50],
            [213, 'Razer BlackWidow V4 Pro',            'Teclado mecánico para gaming con switches ópticos.',         249.99,  9, 'razer-blackwidow-v4-pro.png',     4.8, 50],
            [214, 'SteelSeries Arctis Nova Pro',        'Auriculares gaming con cancelación de ruido.',               399.99,  9, 'steelseries-arctis-nova-pro.png', 4.8, 50],
            [215, 'Elgato Stream Deck XL',              'Controlador con teclas programables para streamers.',        249.99,  9, 'elgato-stream-deck-xl.png',       4.7, 50],
            [216, 'Xbox Series X Controller',           'Mando inalámbrico para Xbox con respuesta precisa.',         149.99,  9, 'xbox-series-x-controller.png',    4.8, 50],
            [217, 'PlayStation DualSense Edge',         'Control premium con botones personalizables para PS5.',      239.99,  9, 'dualsense-edge.png',              4.9, 50],
            [218, 'BenQ Zowie XL2546K Monitor',         'Monitor gaming profesional 240Hz con DyAc+.',                499.99,  9, 'benq-zowie-xl2546k.png',          4.7, 50],
            [219, 'AOC Agon 27G2E',                     'Monitor gaming IPS de 27" con frecuencia de 165Hz.',         269.99,  9, 'aoc-agon-27g2e.png',              4.6, 50],
            [220, 'Razer Viper Ultimate',               'Ratón gaming inalámbrico con sensor de alta precisión.',     129.99,  9, 'razer-viper-ultimate.png',        4.9, 50],
            [221, 'HyperX Cloud II Wireless',           'Auriculares inalámbricos con sonido envolvente 7.1.',        199.99,  9, 'hyperx-cloud-ii-wireless.png',    4.7, 50],
            [222, 'Corsair MM300 Extended Mouse Pad',   'Alfombrilla gigante para teclado y ratón con base.',         59.99,   9, 'corsair-mm300-extended.png',      4.6, 50],
            [223, 'Razer Huntsman Mini',                'Teclado mecánico compacto 60% con switches ópticos.',        129.99,  9, 'razer-huntsman-mini.png',         4.8, 50],
            [224, 'ASUS ROG Strix Scope RX',            'Teclado mecánico RGB con diseño ancho para gaming.',         219.99,  9, 'asus-rog-strix-scope-rx.png',     4.7, 50],
            [225, 'MSI Clutch GM41 Lightweight',        'Ratón gaming ultraligero para sesiones extensas.',           89.99,   9, 'msi-clutch-gm41.png',             4.5, 50],
            [226, 'Philips Hue Play HDMI Sync Box',     'Sincroniza la iluminación con el contenido del televisor.',  229.99,  9, 'philips-hue-play-sync-box.png',   4.4, 50],
            [227, 'Acer Nitro 5 Gaming Laptop',         'Laptop gamer con tarjeta RTX y refrigeración avanzada.',     1099.99, 9, 'acer-nitro-5.png',                4.7, 50],
            [228, 'NZXT H510 Gaming Case',              'Torre para PC con flujo de aire optimizado y diseño limpio.',79.99,   9, 'nzxt-h510.png',                   4.6, 50],
            [229, 'Logitech G502 X Plus',               'Ratón gaming con pesas ajustables y botones.',               149.99,  9, 'logitech-g502-x-plus.png',        4.8, 50],
            [230, 'Razer Naga X',                       'Ratón MMO con 12 botones laterales configurables.',          129.99,  9, 'razer-naga-x.png',                4.7, 50],

            // Accesorios Personales
            [46, 'Ray-Ban Aviator Classic',            'Gafas de sol icónicas de estilo aviador.',                    639.99, 10, 'rayban-aviator.png',              4.9, 50],
            [47, 'Casio G-Shock GA-2100',              'Reloj resistente con diseño "Oak", para uso diario.',         399.99, 10, 'casio-gshock.png',                4.8, 50],
            [48, 'Herschel Classic Backpack',          'Mochila atemporal, resistente y espaciosa para uso diario.',  49.99,  10, 'herschel-classic-backpack.png',   4.7, 50],
            [49, 'Fossil Leather Wallet',              'Cartera de cuero genuino con compartimentos.',                39.99,  10, 'fossil-wallet.png',               4.6, 50],
            [50, 'New Era Cap 59FIFTY',                'Gorra oficial de béisbol con diseño clásico.',                34.99,  10, 'newera-cap.png',                  4.7, 50],

            [231, 'Kate Spade Smart Phone Wallet',     'Billetera de cuero con soporte para teléfono y ranuras.',     79.99,  10, 'kate-spade-wallet.png',           4.6, 50],
            [232, 'Moleskine Classic Notebook',        'Cuaderno de tapa dura para notas y bocetos.',                 24.99,  10, 'moleskine-notebook.png',          4.7, 50],
            [233, 'Fjallraven Kanken Mini',            'Mochila compacta y resistente para uso diario.',              69.99,  10, 'fjallraven-kanken-mini.png',      4.8, 50],
            [234, 'Saddleback Leather Card Holder',    'Porta tarjetas de cuero con diseño minimalista.',             34.99,  10, 'saddleback-card-holder.png',      4.5, 50],
            [235, 'Beats Flex Wireless Earbuds',       'Auriculares inalámbricos cómodos con ajuste seguro.',         59.99,  10, 'beats-flex-earbuds.png',          4.6, 50],
            [236, 'Parker Jotter Ballpoint Pen',       'Bolígrafo elegante con clic clásico y tinta suave.',          19.99,  10, 'parker-jotter-pen.png',           4.7, 50],
            [237, 'Tile Mate Tracker',                 'Localizador Bluetooth para llaves y objetos personales.',     29.99,  10, 'tile-mate-tracker.png',           4.5, 50],
            [238, 'Herschel Supply Tumbler',           'Vaso térmico reutilizable para bebidas calientes y frías.',   24.99,  10, 'herschel-tumbler.png',            4.6, 50],
            [239, 'Oakley Holbrook Sunglasses',        'Gafas de sol deportivas con montura ligera.',                 129.99, 10, 'oakley-holbrook.png',             4.8, 50],
            [240, 'North Face Beanie',                 'Gorro cálido y suave para clima frío.',                       29.99,  10, 'north-face-beanie.png',           4.7, 50],
            [241, 'Mujjo Leather Gloves',              'Guantes táctiles de cuero premium para pantalla táctil.',     49.99,  10, 'mujjo-leather-gloves.png',        4.6, 50],
            [242, 'Anker PowerCore Slim 10000',        'Batería portátil delgada de alta capacidad para smartphone.', 39.99,  10, 'anker-powercore-slim.png',        4.8, 50],
            [243, 'Sony WF-C500 Truly Wireless',       'Auriculares inalámbricos con sonido claro y autonomía.',      99.99,  10, 'sony-wf-c500.png',                4.7, 50],
            [244, 'Fossil Smartwatch Gen 6',           'Smartwatch elegante con seguimiento de actividad.',           199.99, 10, 'fossil-gen6-smartwatch.png',      4.6, 50],
            [245, 'Ray-Ban Wayfarer Folding',          'Gafas de sol plegables fáciles de guardar.',                  179.99, 10, 'rayban-wayfarer-folding.png',     4.8, 50],
            [246, 'Herschel Supply Travel Kit',        'Neceser de viaje con compartimentos.',                        29.99,  10, 'herschel-travel-kit.png',         4.5, 50],
            [247, 'Jack Black Double-Duty Lip Balm',   'Bálsamo labial hidratante con protector solar.',              12.99,  10, 'jackblack-lip-balm.png',          4.7, 50],
            [248, 'Tumi Alpha Key Case',               'Llavero de piel con compartimento para tarjetas y llaves.',   64.99,  10, 'tumi-alpha-key-case.png',         4.6, 50],
            [249, 'Costa Del Mar Sunglasses',          'Gafas de sol polarizadas para protección y estilo.',          159.99, 10, 'costa-del-mar-sunglasses.png',    4.8, 50],
            [250, 'Lululemon Everywhere Belt Bag',     'Riñonera deportiva con múltiples bolsillos.',                 49.99,  10, 'lululemon-belt-bag.png',          4.7, 50],
        ];

        foreach ($productos as $prod) {
            Producto::create([
                'id'           => $prod[0],
                'nombre'       => $prod[1],
                'slug'         => Str::slug($prod[1]),
                'sku'          => 'PRD-' . str_pad($prod[0], 4, '0', STR_PAD_LEFT),
                'descripcion'  => $prod[2],
                'precio'       => $prod[3],
                'categoria_id' => $prod[4],
                'imagen'       => $prod[5],
                'rating'       => $prod[6],
                'stock'        => $prod[7],
                'estado'       => 1,
            ]);
        }

        // 5. Insertar Pedidos de prueba
        $this->call(OrderSeeder::class);
    }
}
