<?php

namespace App\StateMachine;

/**
 * Stateless DSA (Deterministic State Automaton).
 *
 * Each transition is a pure function: (currentState, event) -> nextState | null.
 * No mutation, no side effects. The caller decides what to do with the result.
 */
class StateMachine
{
    /** @var array<string, array<string, string>> */
    private array $transitions;

    public function __construct(array $transitions)
    {
        $this->transitions = $transitions;
    }

    public function canTransition(string $from, string $event): bool
    {
        return isset($this->transitions[$from][$event]);
    }

    public function transition(string $from, string $event): ?string
    {
        return $this->transitions[$from][$event] ?? null;
    }
}

// ── Pre-built machines ──

final class OrderWorkflow
{
    public static function machine(): StateMachine
    {
        return new StateMachine([
            'pending'   => ['confirm' => 'confirmed', 'cancel' => 'cancelled'],
            'confirmed' => ['prepare' => 'preparing', 'cancel' => 'cancelled'],
            'preparing' => ['ready' => 'ready', 'cancel' => 'cancelled'],
            'ready'     => ['serve' => 'served'],
            'served'    => ['complete' => 'completed'],
            'completed' => [],
            'cancelled' => [],
        ]);
    }
}

final class ReservationWorkflow
{
    public static function machine(): StateMachine
    {
        return new StateMachine([
            'pending'   => ['confirm' => 'confirmed', 'cancel' => 'cancelled'],
            'confirmed' => ['seat' => 'seated', 'no_show' => 'no_show', 'cancel' => 'cancelled'],
            'seated'    => ['complete' => 'completed'],
            'completed' => [],
            'cancelled' => [],
            'no_show'   => [],
        ]);
    }
}

final class TableWorkflow
{
    public static function machine(): StateMachine
    {
        return new StateMachine([
            'available' => ['occupy' => 'occupied', 'reserve' => 'reserved'],
            'occupied'  => ['free' => 'cleaning'],
            'reserved'  => ['seat' => 'occupied', 'cancel' => 'available'],
            'cleaning'  => ['ready' => 'available'],
        ]);
    }
}
