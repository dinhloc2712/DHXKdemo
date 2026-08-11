<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\TicketFund;
use App\Models\Tour;
use App\Models\TourCustomer;
use App\Models\TourServiceCost;
use App\Models\TourMaterialCost;
use App\Models\WarehouseRecord;
use App\Models\Itinerary;
use App\Models\User;
use App\Models\StudentProfile;

class BookingAndTourSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'sale1@kbtech.edu.vn')->first() ?? User::first();
        $ticketFund = TicketFund::first();
        $student = StudentProfile::first();

        // 1. Bookings (Flight Tickets)
        Booking::updateOrCreate(
            ['pnr_code' => 'VN2026-NRT-001'],
            [
                'airline_code' => 'VN',
                'customer_name' => [
                    ['name' => $student ? $student->full_name : 'Nguyễn Minh Tuấn', 'cccd' => '001204001122'],
                    ['name' => 'Trần Văn Mạnh', 'cccd' => '001202003344'],
                ],
                'quantity' => 2,
                'phone' => '0912999111',
                'itinerary' => 'Hà Nội (HAN) -> Tokyo (NRT)',
                'flight_date' => now()->addDays(30),
                'net_price' => 18000000.00,
                'selling_price' => 22000000.00,
                'status' => 'issued',
                'customer_payment_status' => 'paid',
                'seller_id' => $seller?->id,
                'trip_type' => 1,
                'note' => 'Vé máy bay xuất cảnh học viên du học & TTS kỳ bay tháng 9.',
                'ticket_type' => 'international',
                'ticket_fund_id' => $ticketFund?->id,
                'fund_status' => 'da_xuat',
                'services' => [
                    ['name' => 'Hành lý ký gửi 46kg', 'quantity' => 2, 'price' => 1500000, 'total' => 3000000],
                ],
            ]
        );

        Booking::updateOrCreate(
            ['pnr_code' => 'VJ2026-ICN-002'],
            [
                'airline_code' => 'VJ',
                'customer_name' => [
                    ['name' => 'Lê Khánh Linh', 'cccd' => '001205005566'],
                ],
                'quantity' => 1,
                'phone' => '0913888222',
                'itinerary' => 'Hà Nội (HAN) -> Seoul (ICN)',
                'flight_date' => now()->addDays(45),
                'net_price' => 7500000.00,
                'selling_price' => 9500000.00,
                'status' => 'issued',
                'customer_payment_status' => 'paid',
                'seller_id' => $seller?->id,
                'trip_type' => 1,
                'note' => 'Vé máy bay du học Hàn Quốc D4-1.',
                'ticket_type' => 'international',
                'ticket_fund_id' => $ticketFund?->id,
                'fund_status' => 'da_xuat',
            ]
        );

        // 2. Tours
        $tour1 = Tour::updateOrCreate(
            ['tour_code' => 'TOUR-JP-5N4D'],
            [
                'name' => 'Tour Khám phá Cung đường Vàng Nhật Bản Tokyo - Fuji - Kyoto - Osaka 5N4Đ',
                'type' => Tour::TYPE_OUTBOUND,
                'departure_date' => now()->addDays(20)->toDateString(),
                'duration' => '5 ngày 4 đêm',
                'price' => 28900000.00,
                'max_participants' => 25,
                'status' => Tour::STATUS_OPEN,
                'deposit_amount' => 10000000.00,
                'destination' => 'Tokyo, Núi Phú Sĩ, Kyoto, Osaka - Nhật Bản',
                'price_includes' => 'Vé máy bay khứ hồi, Khách sạn 3-4*, Các bữa ăn, Visa Nhật, HDV suốt tuyến.',
                'price_excludes' => 'Tiền Tip HDV, Chi phí cá nhân.',
                'in_charge_id' => $seller?->id,
                'consultant_id' => $seller?->id,
                'commission_percent' => 5.00,
            ]
        );

        $tour2 = Tour::updateOrCreate(
            ['tour_code' => 'TOUR-DN-3N2D'],
            [
                'name' => 'Tour Đà Nẵng - Hội An - Bà Nà Hills 3N2Đ',
                'type' => Tour::TYPE_DOMESTIC,
                'departure_date' => now()->addDays(15)->toDateString(),
                'duration' => '3 ngày 2 đêm',
                'price' => 5500000.00,
                'max_participants' => 30,
                'status' => Tour::STATUS_OPEN,
                'deposit_amount' => 2000000.00,
                'destination' => 'Đà Nẵng, Hội An, Bà Nà Hills',
                'price_includes' => 'Vé máy bay khứ hồi, Vé Cáp treo Bà Nà, Khách sạn 4* biển Mỹ Khê.',
                'in_charge_id' => $seller?->id,
                'consultant_id' => $seller?->id,
                'commission_percent' => 3.00,
            ]
        );

        // 3. Tour Customers
        TourCustomer::updateOrCreate(
            ['name' => 'Nguyễn Thị Thu Hà', 'phone' => '0905123456'],
            [
                'tour_id' => $tour1->id,
                'email' => 'thuha.nguyen@gmail.com',
                'gender' => 'nu',
                'id_card' => '001198007788',
                'user_id' => $seller?->id,
                'source' => 'Facebook Tour',
                'status' => 'da_coc',
                'deposit_amount' => 10000000.00,
                'pickup_location' => 'Sân bay Nội Bài - Cổng T2',
                'adult_count' => 2,
                'child_count' => 0,
                'infant_count' => 0,
                'address' => 'Quận Đống Đa, Hà Nội',
            ]
        );

        // 4. Costs & Itineraries
        TourServiceCost::updateOrCreate(
            ['tour_id' => $tour1->id, 'name' => 'Đặt vé máy bay khứ hồi Vietnam Airlines'],
            [
                'supplier' => 'Vietnam Airlines',
                'unit' => 'Vé',
                'quantity' => 25,
                'price' => 500000,
                'total_price' => 12500000.00,
            ]
        );

        $whRecord = WarehouseRecord::first();
        if ($whRecord) {
            TourMaterialCost::updateOrCreate(
                ['tour_id' => $tour1->id, 'warehouse_record_id' => $whRecord->id],
                [
                    'total_price' => 6250000.00,
                ]
            );
        }

        Itinerary::updateOrCreate(
            ['tour_id' => $tour1->id, 'title' => 'Ngày 1: Hà Nội - Tokyo (NRT) - Tháp Tokyo Skytree'],
            [
                'description' => 'Đoàn tập trung tại Sân bay Nội Bài, đáp chuyến bay đi Tokyo. Đến nơi xe đón đoàn thăm quan Skytree và Chùa Asakusa Kannon.',
            ]
        );
    }
}
