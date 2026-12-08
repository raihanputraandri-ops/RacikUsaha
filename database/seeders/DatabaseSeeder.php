<?php

namespace Database\Seeders;

use App\Models\{Ingredient, Recipe, RecipeCategory, RecipeImage, RecipeStep, Role, UmkmProfile, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'umkm', 'member'] as $name) {
            Role::firstOrCreate(['name' => $name]);
        } 

        $admin = Role::where('name', 'admin')->firstOrFail();
        $sellerRole = Role::where('name', 'umkm')->firstOrFail();
        $memberRole = Role::where('name', 'member')->firstOrFail();

        User::updateOrCreate(['email' => 'admin@gmail.com'], ['name' => 'Administrator', 'password' => 'admin123', 'role_id' => $admin->id]);
        $seller = User::updateOrCreate(['email' => 'umkm@racikusaha.test'], ['name' => 'Pemilik UMKM', 'password' => 'password', 'role_id' => $sellerRole->id]);
        $profile = UmkmProfile::updateOrCreate(['user_id' => $seller->id], ['business_name' => 'Dapur Nusantara', 'description' => 'UMKM kuliner rumahan dengan cita rasa Indonesia.', 'address' => 'Bogor']);
        User::updateOrCreate(['email' => 'member@racikusaha.test'], ['name' => 'Member Demo', 'password' => 'password', 'role_id' => $memberRole->id]);

        foreach (['Makanan Utama', 'Camilan', 'Minuman', 'Dessert', 'Kue'] as $name) {
            RecipeCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        $ingredientData = [
            ['Tepung terigu', 'gram', 15], ['Telur', 'butir', 2500], ['Gula pasir', 'gram', 17],
            ['Minyak goreng', 'ml', 20], ['Garam', 'gram', 10], ['Ayam fillet', 'gram', 55],
            ['Bawang putih', 'siung', 700], ['Cabai merah', 'gram', 35], ['Santan', 'ml', 25],
            ['Beras', 'gram', 18], ['Susu cair', 'ml', 22], ['Cokelat batang', 'gram', 85],
            ['Madu', 'gram', 60], ['Kopi bubuk', 'gram', 120], ['Gula aren', 'gram', 30],
            ['Mie instan', 'bungkus', 3000], ['Kol', 'gram', 12], ['Kecap manis', 'ml', 18],
            ['Roti burger', 'buah', 2500], ['Selada', 'gram', 25], ['Tomat', 'buah', 1500],
            ['Keju cheddar', 'gram', 90], ['Pasta', 'gram', 35], ['Saus tomat', 'ml', 20],
            ['Daging sapi', 'gram', 110], ['Sosis', 'buah', 1800], ['Roti tawar', 'lembar', 700],
            ['Apel', 'gram', 30], ['Melon', 'gram', 20], ['Yogurt', 'ml', 35],
            ['Mangga', 'gram', 25],
        ];
        foreach ($ingredientData as [$name, $unit, $price]) {
            Ingredient::updateOrCreate(['name' => $name], ['unit' => $unit, 'price_per_unit' => $price]);
        }

        $recipes = [
            ['Nasi Goreng Kampung', 'Makanan Utama', 'Nasi goreng gurih dengan bumbu sederhana yang selalu bikin rindu rumah.', 2, 20, [['Beras', 400], ['Telur', 2], ['Minyak goreng', 30], ['Bawang putih', 2], ['Garam', 4]], ['Panaskan minyak lalu tumis bawang putih hingga harum.', 'Masukkan telur dan orak-arik sampai matang.', 'Tambahkan nasi serta bumbu, aduk hingga rata dan sajikan.'], 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=900&q=85'],
            ['Ayam Bakar Madu', 'Makanan Utama', 'Ayam bakar manis gurih dengan aroma smoky yang cocok untuk menu jualan.', 4, 45, [['Ayam fillet', 500], ['Madu', 30], ['Bawang putih', 3], ['Garam', 5]], ['Lumuri ayam dengan bawang putih, garam, dan madu.', 'Diamkan 20 menit agar bumbu meresap.', 'Bakar ayam sambil diolesi sisa bumbu hingga kecokelatan.'], 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=900&q=85'],
            ['Pancake Cokelat', 'Kue', 'Pancake lembut dengan lelehan cokelat, favorit untuk sarapan dan dessert box.', 3, 25, [['Tepung terigu', 180], ['Telur', 1], ['Gula pasir', 40], ['Susu cair', 150], ['Cokelat batang', 60]], ['Campur tepung, gula, telur, dan susu sampai menjadi adonan halus.', 'Tuang adonan ke wajan anti lengket dan masak kedua sisinya.', 'Sajikan bertumpuk dengan lelehan cokelat di atasnya.'], 'https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=900&q=85'],
            ['Es Kopi Gula Aren', 'Minuman', 'Minuman kopi susu creamy dengan manis gula aren yang pas.', 2, 10, [['Kopi bubuk', 20], ['Susu cair', 250], ['Gula aren', 50]], ['Seduh kopi dengan air panas lalu sisihkan.', 'Tuang gula aren cair dan es batu ke dalam gelas.', 'Tambahkan susu dan kopi, lalu aduk sebelum diminum.'], 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85'],
            ['Sate Taichan Sambal Pedas', 'Camilan', 'Sate ayam putih yang juicy dengan sambal pedas segar untuk temen ngemil.', 3, 30, [['Ayam fillet', 350], ['Cabai merah', 80], ['Bawang putih', 2], ['Garam', 4], ['Minyak goreng', 20]], ['Potong ayam, bumbui garam dan bawang putih, lalu tusuk.', 'Panggang sate sampai matang dan sedikit kecokelatan.', 'Ulek cabai bersama garam, siram minyak panas, lalu sajikan.'], 'https://images.unsplash.com/photo-1559314809-0d155014e29e?auto=format&fit=crop&w=900&q=85'],
            ['Puding Cokelat Rumahan', 'Dessert', 'Puding cokelat lembut, cocok dijual dalam cup.', 6, 20, [['Susu cair', 500], ['Cokelat batang', 100], ['Gula pasir', 70], ['Tepung terigu', 20]], ['Campur semua bahan dalam panci dan aduk hingga rata.', 'Masak dengan api kecil sambil terus diaduk sampai mengental.', 'Tuang ke cup, dinginkan, dan beri topping sesuai selera.'], 'https://radartasiktv.disway.id/upload/5bfbf76fc2d114055aefaad0af5c36dd.jpeg'],
            ['Telur Balado Rumahan', 'Makanan Utama', 'Telur rebus dengan sambal balado merah yang pedas, gurih, dan mudah dibuat.', 3, 25, [['Telur', 6], ['Cabai merah', 80], ['Bawang putih', 3], ['Minyak goreng', 40], ['Garam', 5]], ['Rebus telur hingga matang, kupas, lalu goreng sebentar sampai berkulit.', 'Haluskan cabai, bawang putih, dan garam.', 'Tumis bumbu hingga harum, masukkan telur, lalu aduk sampai bumbu merata.'], 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=900&q=85'],
            ['Ayam Goreng Tepung Krispi', 'Makanan Utama', 'Ayam goreng berbalut tepung renyah yang cocok untuk menu keluarga maupun jualan.', 4, 40, [['Ayam fillet', 500], ['Tepung terigu', 180], ['Telur', 2], ['Bawang putih', 3], ['Minyak goreng', 500], ['Garam', 6]], ['Bumbui ayam dengan bawang putih dan garam, lalu diamkan 15 menit.', 'Celupkan ayam ke telur, balur dengan tepung terigu hingga rata.', 'Goreng dalam minyak panas sampai matang dan berwarna keemasan.'], 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=900&q=85'],
            ['Es Cokelat Susu', 'Minuman', 'Minuman cokelat creamy dan menyegarkan yang disukai anak-anak hingga orang dewasa.', 2, 10, [['Susu cair', 400], ['Cokelat batang', 80], ['Gula pasir', 30]], ['Lelehkan cokelat dengan sedikit susu menggunakan api kecil.', 'Tambahkan sisa susu dan gula, lalu aduk sampai tercampur.', 'Tuang ke gelas berisi es batu dan sajikan dingin.'], 'https://images.unsplash.com/photo-1541658016709-82535e94bc69?auto=format&fit=crop&w=900&q=85'],
            ['Kue Cubit Cokelat', 'Kue', 'Kue cubit lembut dengan rasa cokelat, pas untuk jajanan sekolah dan teman minum teh.', 12, 30, [['Tepung terigu', 200], ['Telur', 2], ['Gula pasir', 80], ['Susu cair', 150], ['Cokelat batang', 50]], ['Kocok telur dan gula sampai larut, lalu masukkan tepung dan susu.', 'Tambahkan cokelat leleh dan aduk sampai adonan halus.', 'Tuang ke cetakan, masak sampai matang, lalu beri topping sesuai selera.'], 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=900&q=85'],
            ['Sate Ayam Bumbu Madu', 'Camilan', 'Sate ayam empuk dengan olesan madu manis gurih, cocok untuk camilan dan acara keluarga.', 4, 35, [['Ayam fillet', 500], ['Madu', 45], ['Bawang putih', 3], ['Garam', 5], ['Minyak goreng', 20]], ['Potong ayam berbentuk dadu, campur dengan bawang putih, garam, dan madu.', 'Tusuk ayam dan diamkan selama 20 menit.', 'Panggang sambil diolesi sisa bumbu sampai matang dan harum.'], 'https://images.unsplash.com/photo-1529563021893-cc83c992d75d?auto=format&fit=crop&w=900&q=85'],
            ['Pancake Susu Lembut', 'Kue', 'Pancake sederhana bertekstur lembut yang bisa disajikan dengan madu atau cokelat.', 4, 20, [['Tepung terigu', 200], ['Telur', 2], ['Gula pasir', 45], ['Susu cair', 200], ['Madu', 30]], ['Campur tepung, gula, telur, dan susu hingga adonan licin.', 'Tuang satu sendok sayur adonan ke wajan anti lengket.', 'Balik saat muncul gelembung, masak hingga matang, lalu sajikan dengan madu.'], 'https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=900&q=85'],
            ['Mie Goreng Jawa', 'Makanan Utama', 'Mie goreng gurih dengan telur dan sayuran, cocok untuk menu praktis harian.', 2, 15, [['Mie instan', 2], ['Telur', 2], ['Kol', 100], ['Bawang putih', 2], ['Kecap manis', 30]], ['Rebus mie hingga setengah matang lalu tiriskan.', 'Tumis bawang putih dan telur hingga harum.', 'Masukkan mie, kol, dan kecap, lalu aduk sampai bumbu merata.'], 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=900&q=85'],
            ['Burger Ayam Keju', 'Makanan Utama', 'Burger ayam renyah dengan sayuran segar dan keju yang lumer.', 2, 30, [['Roti burger', 2], ['Ayam fillet', 250], ['Tepung terigu', 80], ['Selada', 40], ['Tomat', 1], ['Keju cheddar', 40]], ['Balur ayam dengan tepung lalu goreng sampai renyah.', 'Panggang roti burger sebentar agar harum.', 'Susun roti, selada, ayam, tomat, dan keju lalu sajikan.'], 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=85'],
            ['Pasta Saus Daging', 'Makanan Utama', 'Pasta dengan saus tomat dan daging sapi yang kaya rasa.', 3, 35, [['Pasta', 250], ['Daging sapi', 200], ['Saus tomat', 150], ['Bawang putih', 2], ['Keju cheddar', 30]], ['Rebus pasta sampai al dente lalu tiriskan.', 'Tumis bawang putih dan daging sapi hingga matang.', 'Tambahkan saus tomat, campur dengan pasta, lalu beri keju.'], 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=900&q=85'],
            ['Pizza Roti Teflon', 'Camilan', 'Pizza rumahan dari roti tawar dengan topping sosis dan keju.', 4, 20, [['Roti tawar', 4], ['Saus tomat', 60], ['Sosis', 4], ['Keju cheddar', 80], ['Tomat', 1]], ['Olesi roti tawar dengan saus tomat.', 'Tambahkan irisan sosis, tomat, dan keju.', 'Panggang di teflon tertutup sampai keju meleleh.'], 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=900&q=85'],
            ['Salad Buah Madu', 'Dessert', 'Salad buah segar dengan saus yogurt dan madu yang ringan.', 4, 15, [['Apel', 150], ['Melon', 150], ['Yogurt', 200], ['Madu', 30]], ['Potong apel dan melon menjadi ukuran kecil.', 'Campur yogurt dan madu sebagai saus.', 'Tuang saus ke atas buah lalu dinginkan sebelum disajikan.'], 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85'],
            ['Donat Gula Rumahan', 'Kue', 'Donat empuk bertabur gula yang cocok untuk dijual per kotak.', 10, 50, [['Tepung terigu', 400], ['Telur', 2], ['Gula pasir', 80], ['Susu cair', 180], ['Minyak goreng', 500]], ['Campur tepung, telur, gula, dan susu sampai menjadi adonan.', 'Diamkan adonan hingga mengembang lalu bentuk bulat.', 'Goreng donat sampai keemasan dan taburi gula.'], 'https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=900&q=85'],
            ['Brownies Cokelat Kukus', 'Dessert', 'Brownies kukus lembut dengan rasa cokelat pekat.', 8, 45, [['Tepung terigu', 180], ['Telur', 3], ['Gula pasir', 150], ['Cokelat batang', 120], ['Susu cair', 100]], ['Lelehkan cokelat bersama sedikit susu.', 'Kocok telur dan gula lalu masukkan tepung.', 'Tuang adonan ke loyang dan kukus sampai matang.'], 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=85'],
            ['Jus Mangga Creamy', 'Minuman', 'Minuman mangga segar dengan rasa manis dan tekstur creamy.', 2, 10, [['Mangga', 300], ['Susu cair', 200], ['Madu', 25]], ['Kupas dan potong mangga.', 'Blender mangga bersama susu dan madu.', 'Tuang ke gelas dan sajikan dingin.'], 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?auto=format&fit=crop&w=900&q=85'],
        ];

        foreach ($recipes as [$title, $category, $description, $portion, $time, $items, $steps, $image]) {
            $recipe = Recipe::updateOrCreate(['slug' => Str::slug($title)], [
                'umkm_profile_id' => $profile->id, 'category_id' => RecipeCategory::where('name', $category)->value('id'),
                'title' => $title, 'description' => $description, 'portion' => $portion,
                'preparation_time' => $time, 'status' => 'published',
            ]);
            $pivot = [];
            foreach ($items as [$ingredient, $quantity]) {
                $model = Ingredient::where('name', $ingredient)->firstOrFail();
                $pivot[$model->id] = ['quantity' => $quantity, 'unit' => $model->unit, 'cost_at_time' => $model->price_per_unit, 'subtotal_cost' => $model->price_per_unit * $quantity];
            }
            $recipe->ingredients()->sync($pivot);
            $total = $recipe->ingredients()->sum('recipe_ingredients.subtotal_cost');
            $recipe->update(['estimated_total_cost' => $total, 'estimated_cost_per_portion' => $total / max(1, $portion)]);
            $recipe->steps()->delete();
            foreach ($steps as $number => $instruction) $recipe->steps()->create(['step_number' => $number + 1, 'instruction' => $instruction]);
            RecipeImage::updateOrCreate(['recipe_id' => $recipe->id, 'is_primary' => true], ['image_path' => $image, 'caption' => 'Foto '.$title]);
        }
    }
}
