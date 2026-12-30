<?php

use App\Support\SiteTexts;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replacePhone('+39 347 156 6134', '+39 377 396 6936');
    }

    public function down(): void
    {
        $this->replacePhone('+39 377 396 6936', '+39 347 156 6134');
    }

    private function replacePhone(string $from, string $to): void
    {
        $rows = DB::table('site_texts')
            ->where('key', 'bank.message_html')
            ->where('value', 'like', '%'.$from.'%')
            ->get();

        foreach ($rows as $row) {
            DB::table('site_texts')->where('id', $row->id)->update([
                'value' => str_replace($from, $to, $row->value),
                'updated_at' => now(),
            ]);
        }

        SiteTexts::flush();
    }
};
