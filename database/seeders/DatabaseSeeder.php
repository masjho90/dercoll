<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Produk;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        

        // \App\Mode ls\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Muhammad Sulthony',
            'username' => 'massulthony',
            'email' => 'muhammadsulthony868@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        // User::create([
        //     'name' => 'Mas Toni',
        //     'email' => 'mastoniberkah99@gmail.com',
        //     'password' => bcrypt('12345678')
        // ]);

        User::factory(2)->create();

        Category::create([
            'name' => 'Celana Pendek',
            'slug' => 'celana-pendek'
        ]);

        Category::create([
            'name' => 'Celana Training',
            'slug' => 'celana-training'
        ]);

        Category::create([
            'name' => 'Celana Anak',
            'slug' => 'celana-anak'
        ]);

        Produk::factory(12)->create();

        // Post::create([
        //     'title' => 'Judul Pertama',
        //     'slug' => 'judul-pertama',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis, eum officiis ipsum distinctio, inventore, autem magnam consequatur laudantium fugiat nam laboriosam. Earum odit totam odio. Accusamus, non deserunt, laborum quaerat magnam quae error laudantium eligendi dolorum adipisci, pariatur molestiae aliquam numquam iure rem placeat voluptatibus. At possimus autem ipsa quae soluta nihil ad veritatis. Rem, fugiat. Ut, animi! Impedit non, quod consequuntur aut repellat tenetur ullam at modi magnam officia. Voluptatibus quam doloremque earum maxime maiores ex tempore accusantium dolor quia rerum, adipisci excepturi laudantium. Asperiores magnam eaque molestiae!',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Kedua',
        //     'slug' => 'judul-kedua',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis, eum officiis ipsum distinctio, inventore, autem magnam consequatur laudantium fugiat nam laboriosam. Earum odit totam odio. Accusamus, non deserunt, laborum quaerat magnam quae error laudantium eligendi dolorum adipisci, pariatur molestiae aliquam numquam iure rem placeat voluptatibus. At possimus autem ipsa quae soluta nihil ad veritatis. Rem, fugiat. Ut, animi! Impedit non, quod consequuntur aut repellat tenetur ullam at modi magnam officia. Voluptatibus quam doloremque earum maxime maiores ex tempore accusantium dolor quia rerum, adipisci excepturi laudantium. Asperiores magnam eaque molestiae!',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Ketiga',
        //     'slug' => 'judul-ketiga',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis, eum officiis ipsum distinctio, inventore, autem magnam consequatur laudantium fugiat nam laboriosam. Earum odit totam odio. Accusamus, non deserunt, laborum quaerat magnam quae error laudantium eligendi dolorum adipisci, pariatur molestiae aliquam numquam iure rem placeat voluptatibus. At possimus autem ipsa quae soluta nihil ad veritatis. Rem, fugiat. Ut, animi! Impedit non, quod consequuntur aut repellat tenetur ullam at modi magnam officia. Voluptatibus quam doloremque earum maxime maiores ex tempore accusantium dolor quia rerum, adipisci excepturi laudantium. Asperiores magnam eaque molestiae!',
        //     'category_id' => 2,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Ke Empat',
        //     'slug' => 'judul-ke-empat',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis quos consectetur doloribus quod pariatur exercitationem enim iusto deleniti obcaecati perspiciatis, eum officiis ipsum distinctio, inventore, autem magnam consequatur laudantium fugiat nam laboriosam. Earum odit totam odio. Accusamus, non deserunt, laborum quaerat magnam quae error laudantium eligendi dolorum adipisci, pariatur molestiae aliquam numquam iure rem placeat voluptatibus. At possimus autem ipsa quae soluta nihil ad veritatis. Rem, fugiat. Ut, animi! Impedit non, quod consequuntur aut repellat tenetur ullam at modi magnam officia. Voluptatibus quam doloremque earum maxime maiores ex tempore accusantium dolor quia rerum, adipisci excepturi laudantium. Asperiores magnam eaque molestiae!',
        //     'category_id' => 2,
        //     'user_id' => 2
        // ]);
        
        
    }
}
