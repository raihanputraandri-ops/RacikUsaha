<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('recipe_steps',function(Blueprint $t){$t->id(); $t->foreignId('recipe_id')->constrained()->cascadeOnDelete(); $t->unsignedInteger('step_number'); $t->text('instruction'); $t->timestamps(); $t->unique(['recipe_id','step_number']);});} public function down():void{Schema::dropIfExists('recipe_steps');} };
