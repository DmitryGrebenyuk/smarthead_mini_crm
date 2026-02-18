<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class TicketRepository
{
    protected Ticket $model;

    public function __construct(Ticket $ticket)
    {
        $this->model = $ticket;
    }

    public function all(): Collection
    {
        return $this->model->with('customer')->get();
    }

    public function find(int $id): ?Ticket
    {
        return $this->model->with('customer')->find($id);
    }

    public function create(array $data): Ticket
    {
        return $this->model->create($data);
    }

    public function update(Ticket $ticket, array $data): bool
    {
        return $ticket->update($data);
    }

    public function delete(Ticket $ticket): bool
    {
        return $ticket->delete();
    }

    public function byStatus(string $status): Collection
    {
        return $this->model->where('status', $status)->with('customer')->get();
    }

    public function countForToday(): int
    {
        return $this->model->whereDate('created_at', Carbon::today())->count();
    }

    public function countForWeek(): int
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        return $this->model
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();
    }

    public function countForMonth(): int
    {
        return $this->model
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
    }
}
