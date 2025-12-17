<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use App\Models\PaymentCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CashTransaction>
 */
class CashTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Mengambil ID student secara acak atau buat baru
            'student_id' => Student::inRandomOrder()->value('id') ?? Student::factory(),

            // Logika amount (nominal)
            'amount' => round(fake()->numberBetween(100000, 250000), -3),

            'date_paid' => fake()->dateTimeBetween('-10 years'),
            'transaction_note' => fake()->optional()->word,

            // Mengambil ID user pembuat data
            'created_by' => User::inRandomOrder()->value('id') ?? User::factory(),

            // --- BAGIAN INI SUDAH DIPERBAIKI (DITAMBAH PRICE) ---
            'payment_category_id' => function () {
                // Cek apakah ada kategori di database
                $category = PaymentCategory::first();

                // Jika kosong, buat baru LENGKAP dengan 'price'
                if (!$category) {
                    $category = PaymentCategory::create([
                        'name' => 'SPP',
                        'price' => 100000, // <--- WAJIB ADA KARENA KOLOM INI TIDAK BOLEH KOSONG
                    ]);
                }

                return $category->id;
            },
        ];
    }
}
