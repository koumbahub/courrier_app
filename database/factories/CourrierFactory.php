<?php

namespace Database\Factories;

use App\Models\Courrier;
use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Courrier>
 */
class CourrierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Courrier::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['arrive', 'depart'];
        $statuts = ['arrive', 'impute_division', 'decharge_secretaire', 'impute_agent', 'en_cours', 'traite', 'archive'];
        
        return [
            'reference' => 'CR-' . $this->faker->year() . '-' . $this->faker->numberBetween(1000, 9999),
            'objet' => $this->faker->sentence(6, true),
            'type' => $this->faker->randomElement($types),
            'statut' => $this->faker->randomElement($statuts),
            'date_reception' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'date_traitement' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
            'description' => $this->faker->optional()->paragraph(),
            'id_agent' => User::factory(),
            'id_service' => Service::factory(),
            'fichier_pdf' => $this->faker->optional()->filePath(),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => function (array $attributes) {
                return $attributes['created_at'];
            },
        ];
    }

    /**
     * Indicate that the courrier is of type "arrive".
     */
    public function arrive(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'arrive',
        ]);
    }

    /**
     * Indicate that the courrier is of type "depart".
     */
    public function depart(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'depart',
        ]);
    }

    /**
     * Indicate that the courrier has a specific status.
     */
    public function withStatus(string $statut): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => $statut,
        ]);
    }

    /**
     * Indicate that the courrier is assigned to a specific agent.
     */
    public function assignedTo(User $agent): static
    {
        return $this->state(fn (array $attributes) => [
            'id_agent' => $agent->id,
        ]);
    }

    /**
     * Indicate that the courrier belongs to a specific service.
     */
    public function forService(Service $service): static
    {
        return $this->state(fn (array $attributes) => [
            'id_service' => $service->id,
        ]);
    }

    /**
     * Indicate that the courrier has a PDF file.
     */
    public function withPdf(): static
    {
        return $this->state(fn (array $attributes) => [
            'fichier_pdf' => 'courriers/' . $this->faker->uuid() . '.pdf',
        ]);
    }

    /**
     * Indicate that the courrier is recent (created in the last 30 days).
     */
    public function recent(): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    /**
     * Indicate that the courrier is urgent.
     */
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'objet' => '[URGENT] ' . $this->faker->sentence(6, true),
            'statut' => 'arrive',
        ]);
    }

    /**
     * Indicate that the courrier is processed.
     */
    public function processed(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'traite',
            'date_traitement' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    /**
     * Indicate that the courrier is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'archive',
            'date_traitement' => $this->faker->dateTimeBetween('-6 months', '-1 month'),
        ]);
    }
} 