<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $comments = [
            ['post_id'=>1,'name'=>'Sothea','email'=>'sothea@email.com','content'=>'អត្ថបទល្អណាស់!','status'=>1],
            ['post_id'=>1,'name'=>'Rithy','email'=>'rithy@email.com','content'=>'ចូលចិត្តអត្ថបទនេះ','status'=>1],
            ['post_id'=>2,'name'=>'Meng','email'=>'meng@email.com','content'=>'Very informative','status'=>1],
            ['post_id'=>3,'name'=>'Sophea','email'=>'sophea@email.com','content'=>'Thanks for sharing','status'=>1],
            ['post_id'=>4,'name'=>'Sokha','email'=>'sokha@email.com','content'=>'Good read!','status'=>1],
            ['post_id'=>5,'name'=>'Vann','email'=>'vann@email.com','content'=>'Great review','status'=>1],
            ['post_id'=>6,'name'=>'Chan','email'=>'chan@email.com','content'=>'Nice tips','status'=>1],
            ['post_id'=>7,'name'=>'Lina','email'=>'lina@email.com','content'=>'Helpful article','status'=>1],
            ['post_id'=>8,'name'=>'Kim','email'=>'kim@email.com','content'=>'Interesting!','status'=>1],
            ['post_id'=>9,'name'=>'Srey','email'=>'srey@email.com','content'=>'Thanks!','status'=>1],
        ];

        foreach ($comments as $comment) {
            DB::table('comments')->insert([
                'post_id' => $comment['post_id'],
                'name' => $comment['name'],
                'email' => $comment['email'],
                'content' => $comment['content'],
                'status' => $comment['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
