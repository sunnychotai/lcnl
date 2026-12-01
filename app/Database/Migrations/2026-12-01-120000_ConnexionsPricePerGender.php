<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Connexions: girls and boys can pay different prices (the girls' limited
 * offer), so a booking keeps the price of each instead of one ticket_price.
 * Bookings already made keep the price they were made at.
 */
class ConnexionsPricePerGender extends Migration
{
    public function up()
    {
        $this->forge->addColumn('connexions_bookings', [
            'girl_ticket_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'boy_tickets',
            ],
            'boy_ticket_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'girl_ticket_price',
            ],
        ]);

        $this->db->table('connexions_bookings')
            ->set('girl_ticket_price', 'ticket_price', false)
            ->set('boy_ticket_price', 'ticket_price', false)
            ->update();

        $this->forge->dropColumn('connexions_bookings', 'ticket_price');
    }

    public function down()
    {
        $this->forge->addColumn('connexions_bookings', [
            'ticket_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'boy_tickets',
            ],
        ]);

        // One price per booking again: the boys' price, which is the full one.
        $this->db->table('connexions_bookings')
            ->set('ticket_price', 'boy_ticket_price', false)
            ->update();

        $this->forge->dropColumn('connexions_bookings', ['girl_ticket_price', 'boy_ticket_price']);
    }
}
