<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Parcel;
use App\Models\ParcelEvent;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CashColisSeeder extends Seeder
{
    public function run(): void
    {
        $clients = collect([
            [
                'name' => 'Atlas Commerce SARL',
                'email' => 'logistics@atlascommerce.ma',
                'phone' => '+212 5 22 10 20 30',
                'company' => 'Atlas Commerce',
                'address_line' => 'Angle Bd Zerktouni & Rue Ibn Sina',
                'city' => 'Casablanca',
                'postal_code' => '20100',
            ],
            [
                'name' => 'Lina Benali',
                'email' => 'lina.benali@email.com',
                'phone' => '+212 6 61 22 33 44',
                'company' => null,
                'address_line' => 'Résidence Les Orangers, Apt 12',
                'city' => 'Rabat',
                'postal_code' => '10000',
            ],
            [
                'name' => 'EuroTextile Distribution',
                'email' => 'shipments@eurotextile.eu',
                'phone' => '+33 1 44 55 66 77',
                'company' => 'EuroTextile',
                'address_line' => '12 Rue de la Logistique',
                'city' => 'Paris',
                'postal_code' => '75012',
            ],
            [
                'name' => 'Omar El Idrissi',
                'email' => 'omar.elidrissi@email.com',
                'phone' => '+212 6 70 88 99 00',
                'company' => null,
                'address_line' => 'Quartier Industriel, Zone 3',
                'city' => 'Fès',
                'postal_code' => '30000',
            ],
            [
                'name' => 'MedExpress Pharma',
                'email' => 'supply@medexpress.ma',
                'phone' => '+212 5 23 44 55 66',
                'company' => 'MedExpress',
                'address_line' => 'Parc Technopolis, Bâtiment C',
                'city' => 'Mohammedia',
                'postal_code' => '28810',
            ],
            [
                'name' => 'Sofia Martins',
                'email' => 'sofia.martins@email.com',
                'phone' => '+351 912 345 678',
                'company' => null,
                'address_line' => 'Rua das Flores 45',
                'city' => 'Lisboa',
                'postal_code' => '1200-193',
            ],
        ])->map(fn (array $data) => Client::create($data));

        $receiverPool = [
            ['name' => 'Youssef Amrani', 'email' => 'y.amrani@email.com', 'phone' => '+212 6 12 34 56 78', 'address' => 'Immeuble Al Bahja, Etage 3', 'city' => 'Marrakech'],
            ['name' => 'Camille Dupont', 'email' => 'camille.dupont@email.com', 'phone' => '+33 6 98 76 54 32', 'address' => '18 Avenue Victor Hugo', 'city' => 'Lyon'],
            ['name' => 'Hajar Tazi', 'email' => 'hajar.tazi@email.com', 'phone' => '+212 6 55 44 33 22', 'address' => 'Hay Riad, Villa 7', 'city' => 'Rabat'],
            ['name' => 'James O\'Connor', 'email' => 'j.oconnor@email.com', 'phone' => '+353 87 111 2222', 'address' => 'Docklands Business Park', 'city' => 'Dublin'],
            ['name' => 'Salma Kettani', 'email' => 'salma.kettani@email.com', 'phone' => '+212 6 77 88 99 00', 'address' => 'Corniche, Résidence Marina', 'city' => 'Agadir'],
        ];

        $statusCycle = [
            Parcel::STATUS_DELIVERED,
            Parcel::STATUS_DELIVERED,
            Parcel::STATUS_IN_TRANSIT,
            Parcel::STATUS_PENDING,
            Parcel::STATUS_RETURNED,
            Parcel::STATUS_IN_TRANSIT,
            Parcel::STATUS_DELIVERED,
            Parcel::STATUS_PENDING,
        ];

        for ($i = 0; $i < 42; $i++) {
            $created = Carbon::now()->subDays(random_int(0, 40))->subHours(random_int(0, 20));
            $status = $statusCycle[$i % count($statusCycle)];
            $receiver = $receiverPool[$i % count($receiverPool)];
            $senderClient = $clients->random();

            $deliveredAt = $status === Parcel::STATUS_DELIVERED
                ? (clone $created)->addDays(random_int(1, 5))->addHours(random_int(2, 18))
                : null;

            $parcel = Parcel::create([
                'tracking_number' => Parcel::generateTrackingNumber(),
                'client_id' => $senderClient->id,
                'status' => $status,
                'sender_name' => $senderClient->name,
                'sender_email' => $senderClient->email,
                'sender_phone' => $senderClient->phone,
                'sender_address' => $senderClient->address_line,
                'sender_city' => $senderClient->city,
                'receiver_name' => $receiver['name'],
                'receiver_email' => $receiver['email'],
                'receiver_phone' => $receiver['phone'],
                'receiver_address' => $receiver['address'],
                'receiver_city' => $receiver['city'],
                'weight_kg' => round(random_int(50, 8500) / 100, 2),
                'dimensions' => collect(['24×18×12 cm', '32×24×14 cm', '40×30×20 cm', '55×40×25 cm'])->random(),
                'service_type' => collect(['standard', 'express', 'economy'])->random(),
                'description' => collect([
                    'Electronics — fragile, handle with care',
                    'Garment shipment — 3 cartons',
                    'Pharmaceutical supplies — temperature controlled',
                    'Office supplies and documents',
                    'Spare parts for industrial equipment',
                ])->random(),
                'notes' => $i % 4 === 0 ? 'Call receiver 30 minutes before delivery.' : null,
                'delivered_at' => $deliveredAt,
            ]);

            $parcel->timestamps = false;
            $parcel->created_at = $created;
            $parcel->updated_at = $created;
            if ($deliveredAt) {
                $parcel->delivered_at = $deliveredAt;
            }
            $parcel->save();
            $parcel->timestamps = true;

            $this->seedEvents($parcel->fresh(), $created, $status);
        }
    }

    private function seedEvents(Parcel $parcel, Carbon $created, string $status): void
    {
        $t = clone $created;

        ParcelEvent::create([
            'parcel_id' => $parcel->id,
            'title' => 'Parcel registered',
            'description' => 'Shipment created in CashColis and label generated.',
            'happened_at' => $t,
        ]);

        if (in_array($status, [Parcel::STATUS_IN_TRANSIT, Parcel::STATUS_DELIVERED, Parcel::STATUS_RETURNED], true)) {
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Picked up',
                'description' => 'Collected from sender or drop-off point.',
                'happened_at' => (clone $t)->addHours(6),
            ]);
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Sorting hub',
                'description' => 'Processed at regional sorting facility.',
                'happened_at' => (clone $t)->addDay(),
            ]);
        }

        if ($status === Parcel::STATUS_IN_TRANSIT) {
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Out for delivery',
                'description' => 'Loaded onto delivery route.',
                'happened_at' => (clone $t)->addDays(2),
            ]);
        }

        if ($status === Parcel::STATUS_DELIVERED && $parcel->delivered_at) {
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Out for delivery',
                'description' => 'Courier en route to receiver.',
                'happened_at' => (clone $parcel->delivered_at)->subHours(3),
            ]);
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Delivered',
                'description' => 'Signed by receiver at the door.',
                'happened_at' => $parcel->delivered_at,
            ]);
        }

        if ($status === Parcel::STATUS_RETURNED) {
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Delivery attempt failed',
                'description' => 'Receiver unavailable — notice left.',
                'happened_at' => (clone $t)->addDays(2),
            ]);
            ParcelEvent::create([
                'parcel_id' => $parcel->id,
                'title' => 'Returned to hub',
                'description' => 'Parcel returned to CashColis hub for sender pickup.',
                'happened_at' => (clone $t)->addDays(4),
            ]);
        }
    }
}
