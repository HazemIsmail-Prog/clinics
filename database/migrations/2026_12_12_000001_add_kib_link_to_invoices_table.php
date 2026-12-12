<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKibLinkToInvoicesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('invoices', 'kib_link')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->double('kib_link')->default(0)->after('deema_link');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('invoices', 'kib_link')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('kib_link');
            });
        }
    }
}
