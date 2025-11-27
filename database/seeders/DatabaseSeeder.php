<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {


        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Ori Manu',
            'username' => 'orimanu',
            'email' => 'orimanu@gmail.com',
            'password' => bcrypt('12345')
        ]);

        User::factory(3)->create();

        Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming'
        ]);
        Category::create([
            'name' => 'Web Design',
            'slug' => 'web-design'
        ]);

        Category::create([
            'name' => 'Personal',
            'slug' => 'personal'
        ]);

        Post::factory(20)->create();

        // Post::create([
        //     'title' => 'Judul Pertama',
        //     'category_id' => 1,
        //     'user_id' => 1,
        //     'slug' => 'judul-pertama',
        //     'excerpt' => ' Lorem ipsum dolor sit amet consectetur adipisicing elit ',
        //     'body' => '<p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero dolores cum recusandae sunt quaerat ut blanditiis asperiores eaque reprehenderit totam.</p> <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ea numquam dolorem rem accusamus consequuntur quaerat vitae nostrum, culpa quae et maiores sunt voluptatem! Reiciendis aliquid similique dolore! Minima, nobis cum odit facilis adipisci aperiam maiores? Atque debitis voluptas, officia consequatur consequuntur, sapiente vero, dolorum doloribus repudiandae voluptate nostrum.</p> <p> Magnam eaque sit reiciendis tempora modi atque expedita, rem fuga ipsam incidunt nostrum error voluptates nemo blanditiis accusantium magni minus. Doloremque, repudiandae nisi mollitia quasi amet explicabo ad aliquid fugiat soluta voluptas cum incidunt molestiae iure sit dolorum illo esse aspernatur natus animi quas error sequi rem! Unde assumenda obcaecati ducimus nisi!</p>'
        // ]);

        // Post::create([
        //     'title' => 'Judul Kedua',
        //     'slug' => 'judul-kedua',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit judul kedua',
        //     'body' => '<p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero dolores cum recusandae sunt quaerat ut blanditiis asperiores eaque reprehenderit totam.</p> <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ea numquam dolorem rem accusamus consequuntur quaerat vitae nostrum, culpa quae et maiores sunt voluptatem! Reiciendis aliquid similique dolore! Minima, nobis cum odit facilis adipisci aperiam maiores? Atque debitis voluptas, officia consequatur consequuntur, sapiente vero, dolorum doloribus repudiandae voluptate nostrum.</p> <p> Magnam eaque sit reiciendis tempora modi atque expedita, rem fuga ipsam incidunt nostrum error voluptates nemo blanditiis accusantium magni minus. Doloremque, repudiandae nisi mollitia quasi amet explicabo ad aliquid fugiat soluta voluptas cum incidunt molestiae iure sit dolorum illo esse aspernatur natus animi quas error sequi rem! Unde assumenda obcaecati ducimus nisi!</p>',
        //     'category_id' => 3,
        //     'user_id' => 2
        // ]);

        // Post::create([
        //     'name' => 'Judul Ketiga',
        //     'slug' => 'judul-ketiga',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit judul ketiga',
        //     'body' => '<p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero dolores cum recusandae sunt quaerat ut blanditiis asperiores eaque reprehenderit totam.</p> <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ea numquam dolorem rem accusamus consequuntur quaerat vitae nostrum, culpa quae et maiores sunt voluptatem! Reiciendis aliquid similique dolore! Minima, nobis cum odit facilis adipisci aperiam maiores? Atque debitis voluptas, officia consequatur consequuntur, sapiente vero, dolorum doloribus repudiandae voluptate nostrum.</p> <p> Magnam eaque sit reiciendis tempora modi atque expedita, rem fuga ipsam incidunt nostrum error voluptates nemo blanditiis accusantium magni minus. Doloremque, repudiandae nisi mollitia quasi amet explicabo ad aliquid fugiat soluta voluptas cum incidunt molestiae iure sit dolorum illo esse aspernatur natus animi quas error sequi rem! Unde assumenda obcaecati ducimus nisi!</p>',
        //     'category_id' => 3,
        //     'user_id' => 2
        // ]);
    }
}
