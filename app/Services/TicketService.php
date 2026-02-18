<?php

namespace App\Services;

use App\Models\Customer;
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

    public function createTicket(array $data, array $files = []): Ticket
    {
        $customer = Customer::firstOrCreate(
            ['email' => $data['customer_email']], // уникальность только по email
            [
                'name'  => $data['customer_name'],
                'phone' => $data['customer_phone'],
            ]
        );

        if ($customer->wasRecentlyCreated === false && $customer->phone !== $data['customer_phone']) {
            $customer->phone = $data['customer_phone'];
            $customer->save();
        }

        $exists = Ticket::where('customer_id', $customer->id)
            ->whereDate('created_at', Carbon::today())
            ->exists();
        if ($exists) {
            throw new \Exception('You can submit only one ticket per day.');
        }

        $ticket = $this->repository->create([
            'customer_id' => $customer->id,
            'subject'     => $data['subject'],
            'message'     => $data['message'],
        ]);

        foreach ($files as $file) {
            $ticket->addMedia($file)->toMediaCollection('attachments');
        }

        return $ticket;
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

    public function getStatistics(): array
    {
        return [
            'today' => $this->repository->countForToday(),
            'week'  => $this->repository->countForWeek(),
            'month' => $this->repository->countForMonth(),
        ];
    }
}
