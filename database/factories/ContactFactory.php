<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [

            'category_id' => Category::pluck('id')->random(),
            // bladeでfirt_nameに姓、last_nameに名が使用されているが、
            // ダミー作成時はfirst_nameはlastName、last_nameはfirstNameとする
            'first_name' => fake()->lastName(),
            'last_name' => fake()->firstName(),
            'gender' => fake()->numberBetween(1,3),
            'email' => fake()->email(),
            // 10 or 11桁のハイフンなしの0始まりの番号を作成
            'tel' => fn () => fake()->randomElement([
                fake()->numerify('0#########'),
                fake()->numerify('0##########'),
            ]),
            'address' => fake()->address(),
            // シーディング要件に実際に近い形で値を設定するとあるので
            // 外部テキストでしらべて下記のように設定
            'building' => fn () => fake()->randomElement([
                fake()->lastName() . 'ビル',
                fake()->lastName() . 'マンション',
                fake()->lastName() . 'ハイツ',
                fake()->lastName() . 'レジデンス',
                fake()->lastName() . 'アパート',
                ]) . ' ' . fake()->numberBetween(101, 909) . '号室',
            'detail' => fake()->sentence(),
        ];
    }
}
