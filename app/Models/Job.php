<?php

    namespace App\Models;
    use Illuminate\Database\Eloquent\Model; // is class use for operate with database
    // ORM stands for Object-Relational Mapping, 
    // which is a programming technique that allows 
    // developers to interact with a database using an 
    // object-oriented approach. In Laravel, Eloquent is 
    // the default ORM that provides an elegant and simple way to work with databases.
    use Illuminate\Database\Eloquent\Factories\HasFactory;


    class Job extends Model
    {
        use HasFactory; // is trait use for generate fake data for testing and seeding the database

        protected $table = 'job_listing'; // specify the table name if it doesn't follow Laravel's naming convention
        protected $fillable = ['position', 'salary', 'company']; // specify which attributes are mass assignable
    }
?>