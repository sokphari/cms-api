<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Disable FK checks so truncate works even if comments/post FK exists
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('posts')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $posts = [
            [
                "category_id" => 1,
                "title" => "ព័ត៌មានថ្មីៗ",
                "content" => "អបអរសាទរ! សង្ស័យ ត្រួតពិនិត្យអាកាសយានដ្ឋានថ្មីជាមួយក្រុមហ៊ុន Etihad...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ព័ត៌មានថ្មីៗ",
                "content" => "ទោះជាប្រទេសតូចតែ មានទីក្រុងជួបប្រទៈសមុទ្រដ៏ស្អាតបំផុត...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ព័ត៌មានថ្មីៗ",
                "content" => "តើហេតុអ្វី? សាកលវិទ្យាល័យ ITC ចាប់ផ្តើមបើកវគ្គសិក្សាថ្មី...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "បច្ចេកវិទ្យា",
                "content" => "Muser_idea រៀបចំសន្និសីទតំណាងចែកចាយលើកដំបូងរបស់ខ្លួននៅក្នុងទីផ្សារអាស៊ីប៉ាស៊ីហ្វិក ដោយបង្ហាញពីដំណោះស្រាយពិសេសចំនួន 5",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "បច្ចេកវិទ្យា",
                "content" => "ទោះជាប្រទេសតូចតែ មានទីក្រុងជួបប្រទៈសមុទ្រដ៏ស្អាតបំផុត...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "បច្ចេកវិទ្យា",
                "content" => "តើហេតុអ្វី? សាកលវិទ្យាល័យ ITC ចាប់ផ្តើមបើកវគ្គសិក្សាថ្មី...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កីឡា",
                "content" => "អបអរសាទរ! សង្ស័យ ត្រួតពិនិត្យអាកាសយានដ្ឋានថ្មីជាមួយក្រុមហ៊ុន Etihad...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កីឡា",
                "content" => "ទោះជាប្រទេសតូចតែ មានទីក្រុងជួបប្រទៈសមុទ្រដ៏ស្អាតបំផុត...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កីឡា",
                "content" => "តើហេតុអ្វី? សាកលវិទ្យាល័យ ITC ចាប់ផ្តើមបើកវគ្គសិក្សាថ្មី...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កម្សាន្ដ",
                "content" => "Muser_idea រៀបចំសន្និសីទតំណាងចែកចាយលើកដំបូងរបស់ខ្លួននៅក្នុងទីផ្សារអាស៊ីប៉ាស៊ីហ្វិក ដោយបង្ហាញពីដំណោះស្រាយពិសេសចំនួន 5",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កម្សាន្ដ",
                "content" => "ទោះជាប្រទេសតូចតែ មានទីក្រុងជួបប្រទៈសមុទ្រដ៏ស្អាតបំផុត...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កម្សាន្ដ",
                "content" => "តើហេតុអ្វី? សាកលវិទ្យាល័យ ITC ចាប់ផ្តើមបើកវគ្គសិក្សាថ្មី...",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "សេដ្ឋកិច្ច",
                "content" => "ការវិនិយោគថ្មីនៅកម្ពុជា រំពឹងទុកជំរុញសេដ្ឋកិច្ចរីកចម្រើន ៧% នៅឆ្នាំ ២០២៦",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "សុខភាព",
                "content" => "ការរីករាលដាលនៃជំងឺថ្មីៗ ត្រូវការការប្រុងប្រយ័ត្នពីប្រជាពលរដ្ឋ",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "កសិកម្ម",
                "content" => "បច្ចេកវិទ្យាថ្មីនៅក្នុងវិស័យកសិកម្ម ជំរុញដំណាំចេញទៅក្រៅប្រទេស",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "អប់រំ",
                "content" => "ការផ្លាស់ប្តូរប្រព័ន្ធអប់រំថ្មី ផ្តល់នូវឱកាសថ្មីៗដល់និស្សិត",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "អចលនទ្រព្យ",
                "content" => "ទីផ្សារអចលនទ្រព្យកម្ពុជា មានសញ្ញារីកចម្រើនឡើងវិញក្រោយពីវិបត្តិ",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "តន្ត្រី",
                "content" => "តន្ត្រីថ្មីរបស់តារាចម្រៀងកម្ពុជា ទទួលបានការទទួលស្គាល់អន្តរជាតិ",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ភាសហរដ្ឋ",
                "content" => "ការប្រកួតភាសហរដ្ឋកម្ពុជា បើកឱកាសថ្មីដល់យុវជនខ្មែរ",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ធម្មជាតិ",
                "content" => "ការរកឃើញធម្មជាតិថ្មីនៅក្នុងព្រៃភ្នំក្រវាញ បង្ហាញពីភាពសម្បូរបែប",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "អាហារ",
                "content" => "របបអាហារខ្មែរបុរាណ ត្រលប់មកវិញជាមួយនឹងរសជាតិថ្មី",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ពាណិជ្ជកម្ម",
                "content" => "ផ្សារទំនើបថ្មីនៅរាជធានីភ្នំពេញ បើកទ្វារស្វាគមន៍អតិថិជន",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/86f02077-d25e-4e0b-a668-1805e06401a7?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ទេសចរណ៍",
                "content" => "ទីតាំងទេសចរណ៍ថ្មីនៅខេត្តសៀមរាប ទាក់ទាញភ្ញៀវទេសចរអន្តរជាតិ",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/ece42c55-6cb8-4d51-9551-9d3470c2748a?format=webp"
            ],
            [
                "category_id" => 1,
                "title" => "ប្រវត្តិសាស្ត្រ",
                "content" => "ការរកឃើញបុរាណវត្ថុថ្មីនៅអង្គរ បញ្ជាក់ពីអារ្យធម៌ខ្មែរដ៏អស្ចារ្យ",
                "status" => "1",
                "thumbnail" => "https://business-cambodia.com/cms/assets/a0a4c4f4-d307-48e0-8262-0634a9319588?format=webp"
            ],
             ['category_id'=>1,'title'=>'ទំព័រដើម - មុខមាត់ថ្មី','content'=>'អត្ថបទទំព័រដើមដែលពិពណ៌នាព័ត៌មានថ្មីៗ និងចំណុចទស្សនៈ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb1.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>1,'title'=>'ទំព័រដើម - ចំណេះដឹងថ្មី','content'=>'ព័ត៌មានថ្មីៗនៅទំព័រដើមសម្រាប់អ្នកអានជារៀងរាល់ថ្ងៃ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb2.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'title'=>'ព័ត៌មានថ្មីៗ - ព្រឹត្តិការណ៍សំខាន់','content'=>'ព្រឹត្តិការណ៍ថ្មីៗ ពីទស្សនៈជាតិ និងអន្តរជាតិ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb3.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'title'=>'ព័ត៌មានថ្មីៗ - បច្ចេកទេសព័ត៌មាន','content'=>'ព័ត៌មានបច្ចេកទេសថ្មីៗ និងការវិភាគពាក់ព័ន្ធ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb4.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'title'=>'ព័ត៌មានថ្មីៗ - ចំណេះដឹងទូទៅ','content'=>'អត្ថបទពិពណ៌នាអំពីព្រឹត្តិការណ៍សំខាន់ៗ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb5.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'title'=>'ព័ត៌មានថ្មីៗ - ព័ត៌មានសង្គម','content'=>'ពិពណ៌នាព័ត៌មានសង្គមថ្មីៗ និងវិចារ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb6.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'title'=>'បច្ចេកវិទ្យា - ការបង្ហាញថ្មី','content'=>'បច្ចេកវិទ្យាថ្មីៗ និងការវិភាគអត្ថប្រយោជន៍','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb7.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'title'=>'បច្ចេកវិទ្យា - រចនាបថថ្មី','content'=>'វិភាគបច្ចេកវិទ្យាថ្មី និងសំរបសំរួល','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb8.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'title'=>'បច្ចេកវិទ្យា - ការរីកចម្រើន','content'=>'ការរីកចម្រើនបច្ចេកវិទ្យាថ្មីៗក្នុងទីផ្សារ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb9.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'title'=>'បច្ចេកវិទ្យា - ចំណេះដឹងថ្មី','content'=>'អត្ថបទបច្ចេកវិទ្យាថ្មីៗ និងការពិភាក្សា','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb10.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'title'=>'បច្ចេកវិទ្យា - ប្រព័ន្ធទូទៅ','content'=>'ព័ត៌មានបច្ចេកវិទ្យាថ្មី និងប្រព័ន្ធប្រើប្រាស់','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb11.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>4,'title'=>'កីឡា - បាល់ទាត់','content'=>'ព័ត៌មានកីឡាបាល់ទាត់ថ្មីៗ និងលទ្ធផលប្រកួត','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb12.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>4,'title'=>'កីឡា - ការប្រកួតថ្មី','content'=>'ពិពណ៌នាអំពីការប្រកួតកីឡាសំខាន់ៗ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb13.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>4,'title'=>'កីឡា - ចំណេះដឹងកីឡា','content'=>'អត្ថបទអំពីចំណេះដឹង និងបច្ចេកទេសកីឡា','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb14.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>4,'title'=>'កីឡា - ព័ត៌មានជាតិ','content'=>'ព័ត៌មានកីឡាជាតិនិងការប្រកួតអន្តរជាតិ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb15.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>4,'title'=>'កីឡា - ព័ត៌មានអន្តរជាតិ','content'=>'ពិពណ៌នាអំពីកីឡាអន្តរជាតិ និងវិចារ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb16.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'title'=>'កម្សាន្ត - ទស្សនកិច្ច','content'=>'អត្ថបទកម្សាន្តទាក់ទងទៅនឹងទេសចរណ៍ និងកម្សាន្ត','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb17.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'title'=>'កម្សាន្ត - វប្បធម៌','content'=>'ពិពណ៌នាអំពីវប្បធម៌ និងការកម្សាន្តក្នុងស្រុក','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb18.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'title'=>'កម្សាន្ត - ព័ត៌មានកម្សាន្ត','content'=>'ព័ត៌មានកម្សាន្តថ្មីៗ និងព្រឹត្តិការណ៍សំខាន់','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb19.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'title'=>'កម្សាន្ត - សិល្បៈ','content'=>'អត្ថបទកម្សាន្តអំពីសិល្បៈ និងកម្មវិធីសម្តែង','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb20.jpg','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'title'=>'កម្សាន្ត - ចំណេះដឹង','content'=>'អត្ថបទកម្សាន្ត និងចំណេះដឹងផ្សេងៗ','status'=>1,'thumbnail'=>'https://business-cambodia.com/cms/assets/thumb21.jpg','created_at'=>now(),'updated_at'=>now()],
        
        ];

        foreach ($posts as $post) {
            $userId = rand(1, 3);

            // normalize status
            $status = (isset($post['status']) && preg_match('/\d+/', $post['status'])) ? 1 : 0;

            // slug unique
            $base = Str::slug($post['title']) ?: 'post';
            $slug = $base;
            $i = 1;
            while (DB::table('posts')->where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }

            DB::table('posts')->insert([
                'user_id' => $userId,
                'category_id' => $post['category_id'],
                'title' => $post['title'],
                'slug' => $slug,
                'content' => $post['content'],
                'status' => $status,
                'thumbnail' => $post['thumbnail'] ?? 'posts/default.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
