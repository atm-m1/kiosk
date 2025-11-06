<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('segments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('segments')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('segmentables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segment_id')->constrained()->onDelete('cascade');
            $table->morphs('segmentable'); // segmentable_id and segmentable_type
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('industry')->nullable();
            $table->string('website')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->timestamps();
        });
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('workforce_id');
            $table->text('description')->nullable();
            $table->json('responsibilities');
            $table->json('qualifications');
            $table->date('closing_date')->nullable();
            $table->timestamps();
        });
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // applicant must be a registered user
            $table->text('cover_letter')->nullable();
            $table->string('resume_path')->nullable(); // path to uploaded resume
            $table->json('additional_data')->nullable(); // for dynamic or custom fields
            $table->timestamps();

            $table->unique(['job_vacancy_id', 'user_id']); // prevent duplicate applications
        });
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number');
            $table->text('details')->nullable();
            $table->date('submission_deadline')->nullable();
            $table->boolean('is_open')->default(false); // true = open, false = closed
            $table->timestamps();
        });
        Schema::create('bid_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bid_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // vendor or supplier must be a registered user
            $table->string('company_name');
            $table->string('contact_person')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('proposal_summary')->nullable();
            $table->string('proposal_file_path')->nullable(); // uploaded proposal document
            $table->json('additional_data')->nullable(); // for pricing, terms, etc.
            $table->timestamps();

            $table->unique(['bid_id', 'user_id']); // prevent duplicate submissions
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('bid_submissions');
        Schema::dropIfExists('bids');
        Schema::dropIfExists('job_vacancies');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('segmentables');
        Schema::dropIfExists('segments');
    }
};
