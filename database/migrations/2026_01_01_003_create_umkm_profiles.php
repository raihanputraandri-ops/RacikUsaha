<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('umkm_profiles',function(Blueprint $t){$t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); $t->string('business_name'); $t->text('description')->nullable(); $t->text('address')->nullable(); $t->string('phone',30)->nullable(); $t->string('logo')->nullable(); $t->timestamps();});} public function down():void{Schema::dropIfExists('umkm_profiles');} };
