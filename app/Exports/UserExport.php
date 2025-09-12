<?php

namespace App\Exports;

use App\Services\UserService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    protected $userService;

    public function __construct()
    {
        $this->userService = app(UserService::class);
    }

    /**
     * @return [type]
     */
    public function collection()
    {
        return $this->userService->getUsersForExport();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Created At'];
    }

    /**
     * @param mixed $user
     *
     * @return array
     */
    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->created_at->format('Y-m-d H:i'),
        ];
    }
}
