<?php

namespace App\Services;

use App\Repositories\TicketRepository;
use App\Models\Ticket;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;

class TicketService
{
    protected TicketRepository $repository;

    public function __construct(TicketRepository $repository)
    {
        $this->repository = $repository;
    }

    public function listTickets(): Collection
    {
        return $this->repository->all();
    }

    public function createTicket(array $data): Ticket
    {
        // Бизнес-правило: нельзя отправлять более одной заявки в сутки
        $exists = Ticket::where('customer_id', $data['customer_id'])
            ->whereDate('created_at', Carbon::today())
            ->exists();

        if ($exists) {
            throw new \Exception('You can submit only one ticket per day.');
        }

        // Делегируем запись в базу репозиторию
        return $this->repository->create($data);
    }

    public function updateStatus(Ticket $ticket, string $status): bool
    {
        return $this->repository->update($ticket, [
            'status' => $status,
            'manager_replied_at' => now(),
        ]);
    }

    public function findTicket(int $id): ?Ticket
    {
        return $this->repository->find($id);
    }

    public function getTicketsByStatus(string $status): Collection
    {
        return $this->repository->byStatus($status);
    }
}
