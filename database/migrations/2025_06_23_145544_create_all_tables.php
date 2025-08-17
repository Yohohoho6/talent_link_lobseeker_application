<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

return new class extends Migration
{
    public function up()
    {
        // Roles table (must come first as it's referenced by users)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., 'admin', 'job_seeker'
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->date('date_of_birth')->nullable();
            $table->string('phone')->nullable();
            $table->string('resume_url')->nullable();
            $table->foreignId('role_id')->constrained('roles')->default(2); // Default to job_seeker role
            $table->string('api_token', 80)->unique()->nullable()->default(null);
            $table->rememberToken();
            $table->timestamps();
        });

        // Companies table
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('api_token', 80)->unique()->nullable()->default(null);
            $table->rememberToken();
            $table->timestamps();
        });

        // Categories table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Job posts table
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('salary_range');
            $table->foreignId('category_id')->constrained('categories');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Application status table
        Schema::create('application_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Applications table
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('job_post_id')->constrained('job_posts');
            $table->string('cv_form'); // Path to uploaded CV
            $table->text('description');
            $table->foreignId('status_id')->constrained('application_statuses');
            $table->timestamps();
        });

        // Seed initial data
        Artisan::call('db:seed', [
            '--class' => 'DatabaseSeeder',
            '--force' => true
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('applications');
        Schema::dropIfExists('application_statuses');
        Schema::dropIfExists('job_posts');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};