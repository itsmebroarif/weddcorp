<?php

namespace Database\Factories;

use App\Core\Enums\MessageChannel;
use App\Modules\Notifications\Models\MessageTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MessageTemplate>
 */
class MessageTemplateFactory extends Factory
{
    protected $model = MessageTemplate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->words(3, true));

        return [
            'channel' => MessageChannel::Whatsapp,
            'key' => Str::lower(Str::random(8)),
            'name' => $name,
            'body' => 'Halo {{nama}}, terima kasih sudah menghubungi kami.',
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
