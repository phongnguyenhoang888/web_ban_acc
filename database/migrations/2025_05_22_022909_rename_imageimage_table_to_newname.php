
   <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Ví dụ đổi tên cột 'old_name' thành 'new_name'
            $table->renameColumn('imageimage', 'image');

        

            // Ví dụ thay đổi kiểu dữ liệu (cần package doctrine/dbal)
            // $table->string('column_name', 100)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
       
    }
};


