<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $id = DB::table('users')->insertGetId([
            'name'      =>  'Joel Omari',
            'username'  =>  'jomar',
            'email'     =>  'joelomari@gmail.com',
            'password'  =>  bcrypt('mpesa2024'),
            'status'    =>  true,

        ]);
        DB::table('user_roles')->insert([
            'user_id'       =>  $id,
            'access_name'   =>  'users',
            'access_value'  =>  serialize(['add','update','delete'])
        ]);
        // $id = DB::table('users')->insertGetId([
        //     'name'      =>  'Timon Wasilwa',
        //     'username'  =>  'twasilwa',
        //     'email'     =>  'timwasilwa2013@gmail.com',
        //     'password'  =>  bcrypt('khaemba1994'),
        //     'status'    =>  true,

        // ]);
        // DB::table('user_roles')->insert([
        //     'user_id'       =>  $id,
        //     'access_name'   =>  'users',
        //     'access_value'  =>  serialize(['add','update','delete'])
        // ]);



    }
}
