<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SimpleRequisitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert requisitions one by one to avoid column count issues
        
        // REQ-2024-001 - Submetido
        \DB::table('requisitions')->insert([
            'tag' => 'REQ-2024-001',
            'request_user_id' => 3,
            'level_id' => 2,
            'request_days' => 7,
            'end_date' => Carbon::now()->addDays(7),
            'obs' => 'Necessário para projeto de programação',
            'course' => 'Programação Web',
            'class' => 'Turma A',
            'ufcd' => 'UFCD-1234',
            'teacher' => 'Prof. Silva',
            'requested_at' => Carbon::now()->subDays(2),
            'created_by' => 3,
            'created_at' => Carbon::now()->subDays(2),
            'updated_at' => Carbon::now()->subDays(2)
        ]);

        // REQ-2024-002 - Aguarda Levantamento
        \DB::table('requisitions')->insert([
            'tag' => 'REQ-2024-002',
            'request_user_id' => 4,
            'level_id' => 3,
            'request_days' => 14,
            'end_date' => Carbon::now()->addDays(14),
            'obs' => 'Equipamento para aula prática',
            'course' => 'Redes de Computadores',
            'class' => 'Turma B',
            'ufcd' => 'UFCD-5678',
            'teacher' => 'Prof. Santos',
            'approved_at' => Carbon::now()->subDays(1),
            'approved_by' => 2,
            'requested_at' => Carbon::now()->subDays(3),
            'created_by' => 4,
            'created_at' => Carbon::now()->subDays(3),
            'updated_at' => Carbon::now()->subDays(1)
        ]);

        // REQ-2024-003 - Requisitado
        \DB::table('requisitions')->insert([
            'tag' => 'REQ-2024-003',
            'request_user_id' => 5,
            'level_id' => 4,
            'request_days' => 5,
            'end_date' => Carbon::now()->addDays(5),
            'obs' => 'Para demonstração em sala',
            'course' => 'Sistemas Operativos',
            'class' => 'Turma C',
            'ufcd' => 'UFCD-9012',
            'teacher' => 'Prof. Costa',
            'approved_at' => Carbon::now()->subDays(2),
            'approved_by' => 2,
            'picked_up_at' => Carbon::now()->subDays(1),
            'picked_up_by' => 'Paulo Pinto',
            'requested_at' => Carbon::now()->subDays(4),
            'created_by' => 5,
            'created_at' => Carbon::now()->subDays(4),
            'updated_at' => Carbon::now()->subDays(1)
        ]);

        // REQ-2024-004 - Expirado
        \DB::table('requisitions')->insert([
            'tag' => 'REQ-2024-004',
            'request_user_id' => 6,
            'level_id' => 5,
            'request_days' => 3,
            'end_date' => Carbon::now()->subDays(2),
            'obs' => 'Equipamento para teste',
            'course' => 'Bases de Dados',
            'class' => 'Turma D',
            'ufcd' => 'UFCD-3456',
            'teacher' => 'Prof. Oliveira',
            'approved_at' => Carbon::now()->subDays(5),
            'approved_by' => 2,
            'requested_at' => Carbon::now()->subDays(8),
            'created_by' => 6,
            'created_at' => Carbon::now()->subDays(8),
            'updated_at' => Carbon::now()->subDays(2)
        ]);

        // REQ-2024-005 - Cancelado
        \DB::table('requisitions')->insert([
            'tag' => 'REQ-2024-005',
            'request_user_id' => 3,
            'level_id' => 6,
            'request_days' => 10,
            'end_date' => Carbon::now()->addDays(10),
            'obs' => 'Cancelado por mudança de planos',
            'course' => 'Desenvolvimento Mobile',
            'class' => 'Turma E',
            'ufcd' => 'UFCD-7890',
            'teacher' => 'Prof. Ferreira',
            'canceled_at' => Carbon::now()->subDays(1),
            'canceled_by' => 3,
            'canceled_obs' => 'Mudança no cronograma da disciplina',
            'requested_at' => Carbon::now()->subDays(3),
            'created_by' => 3,
            'created_at' => Carbon::now()->subDays(3),
            'updated_at' => Carbon::now()->subDays(1)
        ]);

        // Insert requisition lines
        \DB::table('requisition_lines')->insert([
            [
                'requisition_id' => 1,
                'equipment_id' => 1,
                'delivery_status' => 0,
                'return_status' => 0,
                'is_active' => 1,
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2)
            ],
            [
                'requisition_id' => 2,
                'equipment_id' => 2,
                'delivery_status' => 0,
                'return_status' => 0,
                'is_active' => 1,
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3)
            ],
            [
                'requisition_id' => 3,
                'equipment_id' => 3,
                'delivery_status' => 1,
                'return_status' => 0,
                'is_active' => 1,
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(1)
            ],
            [
                'requisition_id' => 4,
                'equipment_id' => 4,
                'delivery_status' => 1,
                'return_status' => 0,
                'is_active' => 1,
                'created_at' => Carbon::now()->subDays(8),
                'updated_at' => Carbon::now()->subDays(8)
            ],
            [
                'requisition_id' => 5,
                'equipment_id' => 5,
                'delivery_status' => 0,
                'return_status' => 0,
                'is_active' => 0,
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(1)
            ]
        ]);
    }
}
