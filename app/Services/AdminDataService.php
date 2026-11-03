<?php

namespace App\Services;

class AdminDataService
{
    public static function getStats(): array
    {
        return [
            'total_users' => 14250,
            'active_users' => 3842,
            'inactive_users' => 10408,
            'orders_received' => 486,
            'orders_completed' => 412,
            'orders_pending' => 74,
            'scrap_requests_today' => 38,
            'revenue_month' => 4825000,
        ];
    }

    public static function getProducts(): array
    {
        if (!session()->has('admin_products')) {
            $default = [
                [
                    'id' => 1,
                    'name' => 'Sony Bravia 4K Ultra HD Smart LED TV',
                    'category' => 'Television',
                    'brand' => 'Sony',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW',
                    'status' => 'In Stock',
                    'sizes' => [
                        ['size' => '32 Inch', 'price' => 14500, 'scrap_price' => 2200],
                        ['size' => '43 Inch', 'price' => 24900, 'scrap_price' => 3500],
                        ['size' => '55 Inch', 'price' => 38500, 'scrap_price' => 4800],
                        ['size' => '65 Inch', 'price' => 54000, 'scrap_price' => 6200],
                    ],
                    'created_at' => '2026-10-18',
                ],
                [
                    'id' => 2,
                    'name' => 'Voltas 5-Star Inverter Split AC',
                    'category' => 'Air Conditioner',
                    'brand' => 'Voltas',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB26zXU1d77cKqG1tq7WvJ8k3M6Lq7oZp_Zk1p9p7eQ8rV4fN3mB9xX1d6pQ5r7sT8uW2y4zA9bC6dE',
                    'status' => 'In Stock',
                    'sizes' => [
                        ['size' => '1.0 Ton', 'price' => 17500, 'scrap_price' => 5200],
                        ['size' => '1.5 Ton', 'price' => 22500, 'scrap_price' => 7800],
                        ['size' => '2.0 Ton', 'price' => 28000, 'scrap_price' => 9200],
                    ],
                    'created_at' => '2026-10-21',
                ],
                [
                    'id' => 3,
                    'name' => 'Samsung Double Door Frost-Free Refrigerator',
                    'category' => 'Refrigerator',
                    'brand' => 'Samsung',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyDk6Gf3h7Qn0aB5xY1mZ9wE7vK3pP8qR2sT6uV1xY4zA7bC9dE2fG5hJ8kL1mN3pQ6rS9tU2vW5xY',
                    'status' => 'In Stock',
                    'sizes' => [
                        ['size' => '192 Litres', 'price' => 11500, 'scrap_price' => 2800],
                        ['size' => '253 Litres', 'price' => 16800, 'scrap_price' => 3900],
                        ['size' => '324 Litres', 'price' => 23500, 'scrap_price' => 5200],
                    ],
                    'created_at' => '2026-10-25',
                ],
                [
                    'id' => 4,
                    'name' => 'LG AI Direct Drive Front Load Washing Machine',
                    'category' => 'Washing Machine',
                    'brand' => 'LG',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDrJ4b5G8k2Lm9nQ1pP3sT6uV8xY2zA5bC7dE9fG1hJ3kL5mN7pQ9rS1tU3vW5xY7zA9bC1dE3fG5hJ',
                    'status' => 'In Stock',
                    'sizes' => [
                        ['size' => '6.5 Kg', 'price' => 18900, 'scrap_price' => 2400],
                        ['size' => '7.5 Kg', 'price' => 23500, 'scrap_price' => 3100],
                        ['size' => '8.5 Kg', 'price' => 29000, 'scrap_price' => 3800],
                    ],
                    'created_at' => '2026-10-29',
                ],
            ];
            session(['admin_products' => $default]);
        }
        return session('admin_products');
    }

    public static function addProduct(array $data): void
    {
        $products = self::getProducts();
        $newId = count($products) > 0 ? max(array_column($products, 'id')) + 1 : 1;
        $data['id'] = $newId;
        $data['created_at'] = date('Y-m-d');
        $products[] = $data;
        session(['admin_products' => $products]);
    }

    public static function getScrapRequests(): array
    {
        if (!session()->has('admin_scrap_requests')) {
            $default = [
                [
                    'id' => 'SCR-8841',
                    'user_name' => 'Ramesh Narayanan',
                    'mobile' => '+91 98401 22384',
                    'product' => 'Television',
                    'size' => '55 Inch Smart LED',
                    'brand' => 'Sony',
                    'quote' => 4800,
                    'locality' => 'Anna Nagar West',
                    'status' => 'Inspection Scheduled',
                    'date' => '2026-11-03',
                ],
                [
                    'id' => 'SCR-8842',
                    'user_name' => 'Kavitha Sundaram',
                    'mobile' => '+91 94440 98112',
                    'product' => 'Split Air Conditioner',
                    'size' => '1.5 Ton Copper Coil',
                    'brand' => 'Voltas',
                    'quote' => 7800,
                    'locality' => 'Adyar Shastri Nagar',
                    'status' => 'Pickup Completed',
                    'date' => '2026-11-03',
                ],
                [
                    'id' => 'SCR-8843',
                    'user_name' => 'Dr. Balaji Vijay',
                    'mobile' => '+91 98842 55671',
                    'product' => 'Refrigerator',
                    'size' => '260 Litres Double Door',
                    'brand' => 'Samsung',
                    'quote' => 3900,
                    'locality' => 'Velachery Main Rd',
                    'status' => 'Pending Verification',
                    'date' => '2026-11-02',
                ],
                [
                    'id' => 'SCR-8844',
                    'user_name' => 'Mohamed Irfan',
                    'mobile' => '+91 97910 44320',
                    'product' => 'Washing Machine',
                    'size' => '7.5 Kg Front Load',
                    'brand' => 'LG',
                    'quote' => 3100,
                    'locality' => 'T. Nagar Panagal Park',
                    'status' => 'Paid via UPI',
                    'date' => '2026-11-02',
                ],
                [
                    'id' => 'SCR-8845',
                    'user_name' => 'Sujatha Parthasarathy',
                    'mobile' => '+91 98414 77291',
                    'product' => 'Window Air Conditioner',
                    'size' => '1.5 Ton Heavy Chassis',
                    'brand' => 'Blue Star',
                    'quote' => 6400,
                    'locality' => 'Mylapore Luz Corner',
                    'status' => 'Inspection Scheduled',
                    'date' => '2026-11-01',
                ],
                [
                    'id' => 'SCR-8846',
                    'user_name' => 'Ganesh Prasad',
                    'mobile' => '+91 99620 18834',
                    'product' => 'Microwave Oven',
                    'size' => '27 Litres Convection',
                    'brand' => 'Panasonic',
                    'quote' => 1200,
                    'locality' => 'OMR Thoraipakkam',
                    'status' => 'Pickup Completed',
                    'date' => '2026-11-01',
                ],
                [
                    'id' => 'SCR-8847',
                    'user_name' => 'Deepika S.',
                    'mobile' => '+91 98408 61250',
                    'product' => 'Television',
                    'size' => '43 Inch Full HD',
                    'brand' => 'Samsung',
                    'quote' => 3500,
                    'locality' => 'Besant Nagar 4th Avenue',
                    'status' => 'Paid via UPI',
                    'date' => '2026-10-31',
                ],
            ];
            session(['admin_scrap_requests' => $default]);
        }
        return session('admin_scrap_requests');
    }

    public static function getSecondHandProducts(): array
    {
        if (!session()->has('admin_second_hand')) {
            $default = [
                [
                    'id' => 101,
                    'title' => 'Sony Bravia 55" 4K Google TV (Pre-owned)',
                    'brand' => 'Sony',
                    'size' => '55 Inch (139 cm)',
                    'condition' => 'Grade A+ (Like New)',
                    'price' => 38900,
                    'original_price' => 69900,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW',
                    'stock' => 8,
                    'orders_received' => 24,
                    'warranty' => '6 Months Standard',
                    'status' => 'Available',
                ],
                [
                    'id' => 102,
                    'title' => 'Daikin 1.5 Ton 5-Star Inverter AC (Certified)',
                    'brand' => 'Daikin',
                    'size' => '1.5 Ton Split AC',
                    'condition' => 'Grade A (Certified Tested)',
                    'price' => 21500,
                    'original_price' => 44000,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB26zXU1d77cKqG1tq7WvJ8k3M6Lq7oZp_Zk1p9p7eQ8rV4fN3mB9xX1d6pQ5r7sT8uW2y4zA9bC6dE',
                    'stock' => 14,
                    'orders_received' => 42,
                    'warranty' => '6 Months Standard',
                    'status' => 'Available',
                ],
                [
                    'id' => 103,
                    'title' => 'Samsung 260L Digital Inverter Frost Free Fridge',
                    'brand' => 'Samsung',
                    'size' => '260 Litres Double Door',
                    'condition' => 'Grade A (Refurbished)',
                    'price' => 15200,
                    'original_price' => 31900,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyDk6Gf3h7Qn0aB5xY1mZ9wE7vK3pP8qR2sT6uV1xY4zA7bC9dE2fG5hJ8kL1mN3pQ6rS9tU2vW5xY',
                    'stock' => 11,
                    'orders_received' => 31,
                    'warranty' => '6 Months Standard',
                    'status' => 'Available',
                ],
                [
                    'id' => 104,
                    'title' => 'Bosch 7.5 Kg Inverter Front Load Washing Machine',
                    'brand' => 'Bosch',
                    'size' => '7.5 Kg German Engine',
                    'condition' => 'Grade A+ (Like New)',
                    'price' => 22900,
                    'original_price' => 45000,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDrJ4b5G8k2Lm9nQ1pP3sT6uV8xY2zA5bC7dE9fG1hJ3kL5mN7pQ9rS1tU3vW5xY7zA9bC1dE3fG5hJ',
                    'stock' => 6,
                    'orders_received' => 19,
                    'warranty' => '6 Months Standard',
                    'status' => 'Available',
                ],
                [
                    'id' => 105,
                    'title' => 'LG 43" 4K Smart NanoCell Television',
                    'brand' => 'LG',
                    'size' => '43 Inch UHD',
                    'condition' => 'Grade A (Tested)',
                    'price' => 23400,
                    'original_price' => 42900,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW',
                    'stock' => 9,
                    'orders_received' => 28,
                    'warranty' => '6 Months Standard',
                    'status' => 'Available',
                ],
                [
                    'id' => 106,
                    'title' => 'Voltas 1.0 Ton 3-Star High Ambience Split AC',
                    'brand' => 'Voltas',
                    'size' => '1.0 Ton Copper',
                    'condition' => 'Grade B+ (Good)',
                    'price' => 15900,
                    'original_price' => 33500,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB26zXU1d77cKqG1tq7WvJ8k3M6Lq7oZp_Zk1p9p7eQ8rV4fN3mB9xX1d6pQ5r7sT8uW2y4zA9bC6dE',
                    'stock' => 5,
                    'orders_received' => 16,
                    'warranty' => '3 Months Warranty',
                    'status' => 'Available',
                ],
            ];
            session(['admin_second_hand' => $default]);
        }
        return session('admin_second_hand');
    }

    public static function addSecondHandProduct(array $data): void
    {
        $products = self::getSecondHandProducts();
        $newId = count($products) > 0 ? max(array_column($products, 'id')) + 1 : 101;
        $data['id'] = $newId;
        $data['orders_received'] = 0;
        $data['status'] = 'Available';
        $products[] = $data;
        session(['admin_second_hand' => $products]);
    }

    public static function getActiveUsers(): array
    {
        // Users who bought or sold in the last 1 month (from 2026-10-03 to 2026-11-03)
        return [
            [
                'id' => 'USR-1092',
                'name' => 'Karthik Subramanian',
                'email' => 'karthik.subramanian@gmail.com',
                'phone' => '+91 98401 92831',
                'locality' => 'Anna Nagar East, Chennai',
                'activity_type' => 'Sold Appliance (Scrap)',
                'appliance' => 'Voltas 1.5 Ton AC',
                'transaction_amount' => 8400,
                'last_active_date' => '2026-11-02',
                'days_ago' => '1 day ago',
                'total_transactions' => 3,
                'status' => 'Active',
            ],
            [
                'id' => 'USR-1093',
                'name' => 'Priya Venkatesh',
                'email' => 'priya.venkatesh@yahoo.com',
                'phone' => '+91 94440 18273',
                'locality' => 'Velachery, Chennai',
                'activity_type' => 'Bought 2nd Hand Product',
                'appliance' => 'LG 260L Refrigerator',
                'transaction_amount' => 15200,
                'last_active_date' => '2026-10-31',
                'days_ago' => '3 days ago',
                'total_transactions' => 2,
                'status' => 'Active',
            ],
            [
                'id' => 'USR-1094',
                'name' => 'Dr. Arunachalam S.',
                'email' => 'arun.doctor@apollo.com',
                'phone' => '+91 98842 19934',
                'locality' => 'Adyar, Chennai',
                'activity_type' => 'Sold Appliance (Scrap)',
                'appliance' => 'Daikin 2.0 Ton Inverter AC',
                'transaction_amount' => 9200,
                'last_active_date' => '2026-10-29',
                'days_ago' => '5 days ago',
                'total_transactions' => 4,
                'status' => 'Active',
            ],
            [
                'id' => 'USR-1095',
                'name' => 'Divya & Raghavan',
                'email' => 'raghavan.divya@tcs.com',
                'phone' => '+91 97910 88219',
                'locality' => 'T. Nagar, Chennai',
                'activity_type' => 'Sold Appliance (Scrap)',
                'appliance' => 'Sony 55" LED TV',
                'transaction_amount' => 4800,
                'last_active_date' => '2026-10-27',
                'days_ago' => '7 days ago',
                'total_transactions' => 1,
                'status' => 'Active',
            ],
            [
                'id' => 'USR-1096',
                'name' => 'Mohamed Faizal',
                'email' => 'faizal.m@infosys.com',
                'phone' => '+91 98414 62719',
                'locality' => 'OMR Thoraipakkam, Chennai',
                'activity_type' => 'Bought 2nd Hand Product',
                'appliance' => 'Sony Bravia 55" 4K TV',
                'transaction_amount' => 38900,
                'last_active_date' => '2026-10-20',
                'days_ago' => '14 days ago',
                'total_transactions' => 2,
                'status' => 'Active',
            ],
            [
                'id' => 'USR-1097',
                'name' => 'Ananya Sundaram',
                'email' => 'ananya.sundaram@gmail.com',
                'phone' => '+91 99620 44819',
                'locality' => 'Besant Nagar, Chennai',
                'activity_type' => 'Bought 2nd Hand Product',
                'appliance' => 'Bosch 7.5 Kg Washing Machine',
                'transaction_amount' => 22900,
                'last_active_date' => '2026-10-15',
                'days_ago' => '19 days ago',
                'total_transactions' => 3,
                'status' => 'Active',
            ],
            [
                'id' => 'USR-1098',
                'name' => 'Senthil Kumaran',
                'email' => 'senthil.k@zoho.com',
                'phone' => '+91 98408 33190',
                'locality' => 'Tambaram Sanatorium, Chennai',
                'activity_type' => 'Sold Appliance (Scrap)',
                'appliance' => 'Samsung 192L Refrigerator',
                'transaction_amount' => 2800,
                'last_active_date' => '2026-10-09',
                'days_ago' => '25 days ago',
                'total_transactions' => 1,
                'status' => 'Active',
            ],
        ];
    }

    public static function getInactiveUsers(): array
    {
        // Users who have NOT bought or sold in > 1 month (Prior to 2026-10-03)
        return [
            [
                'id' => 'USR-0812',
                'name' => 'Rajesh Chandran',
                'email' => 'rajesh.c77@gmail.com',
                'phone' => '+91 98402 77119',
                'locality' => 'Kilpauk, Chennai',
                'last_transaction_type' => 'Sold Scrap (TV 32")',
                'last_active_date' => '2026-08-14',
                'dormancy_period' => '81 days inactive',
                'total_historical_spend' => 2200,
                'status' => 'Dormant',
            ],
            [
                'id' => 'USR-0813',
                'name' => 'Meenakshi Iyer',
                'email' => 'meena.iyer92@yahoo.com',
                'phone' => '+91 94441 55210',
                'locality' => 'Nungambakkam, Chennai',
                'last_transaction_type' => 'Bought 2nd Hand Microwave',
                'last_active_date' => '2026-07-28',
                'dormancy_period' => '98 days inactive',
                'total_historical_spend' => 6500,
                'status' => 'Dormant',
            ],
            [
                'id' => 'USR-0814',
                'name' => 'Venkatesan R.',
                'email' => 'venkat.ram@outlook.com',
                'phone' => '+91 98840 91822',
                'locality' => 'Porur DLF, Chennai',
                'last_transaction_type' => 'Sold Scrap (Window AC)',
                'last_active_date' => '2026-06-19',
                'dormancy_period' => '137 days inactive',
                'total_historical_spend' => 4500,
                'status' => 'Dormant',
            ],
            [
                'id' => 'USR-0815',
                'name' => 'Geetha Sridhar',
                'email' => 'geetha.sridhar@gmail.com',
                'phone' => '+91 97909 33281',
                'locality' => 'Guindy Race View, Chennai',
                'last_transaction_type' => 'Service Request (AC Tuneup)',
                'last_active_date' => '2026-05-10',
                'dormancy_period' => '177 days inactive',
                'total_historical_spend' => 199,
                'status' => 'Dormant',
            ],
            [
                'id' => 'USR-0816',
                'name' => 'Vijay Anand M.',
                'email' => 'vijayanand.m@cognizant.com',
                'phone' => '+91 98411 66290',
                'locality' => 'Sholinganallur, Chennai',
                'last_transaction_type' => 'Bought 2nd Hand TV 43"',
                'last_active_date' => '2026-04-02',
                'dormancy_period' => '215 days inactive',
                'total_historical_spend' => 21900,
                'status' => 'Dormant',
            ],
        ];
    }

    public static function getServiceRequests(): array
    {
        return [
            [
                'id' => 'SRV-401',
                'customer_name' => 'Subramanian Swaminathan',
                'mobile' => '+91 98400 48291',
                'appliance' => 'Voltas 1.5 Ton 3-Star Inverter AC',
                'issue' => 'Cooling coil low cooling & refrigerant gas diagnostic',
                'pincode' => '600028 (R.A. Puram)',
                'slot' => 'Today • 2:00 PM - 4:00 PM',
                'fee' => 199,
                'status' => 'Technician Assigned',
                'technician' => 'Murugan K. (ID #712)',
            ],
            [
                'id' => 'SRV-402',
                'customer_name' => 'Nandhini Prakash',
                'mobile' => '+91 94440 19283',
                'appliance' => 'Samsung 260L Double Door Refrigerator',
                'issue' => 'Freezer compartment frosting up & fan vibration noise',
                'pincode' => '600040 (Anna Nagar)',
                'slot' => 'Today • 4:30 PM - 6:30 PM',
                'fee' => 199,
                'status' => 'In Progress',
                'technician' => 'Saravanan D. (ID #640)',
            ],
            [
                'id' => 'SRV-403',
                'customer_name' => 'Ashwin Kumar',
                'mobile' => '+91 98841 82910',
                'appliance' => 'LG 7.0 Kg Front Load Washing Machine',
                'issue' => 'Drain pump error code OE during spin cycle',
                'pincode' => '600042 (Velachery)',
                'slot' => 'Tomorrow • 10:00 AM - 12:00 PM',
                'fee' => 199,
                'status' => 'Scheduled',
                'technician' => 'Dinesh V. (ID #805)',
            ],
            [
                'id' => 'SRV-404',
                'customer_name' => 'Lakshmi Narayanan',
                'mobile' => '+91 97910 33819',
                'appliance' => 'Sony Bravia 43" 4K Smart TV',
                'issue' => 'Horizontal display lines on startup & power board check',
                'pincode' => '600017 (T. Nagar)',
                'slot' => 'Tomorrow • 2:00 PM - 4:00 PM',
                'fee' => 199,
                'status' => 'Scheduled',
                'technician' => 'Karthick R. (ID #522)',
            ],
            [
                'id' => 'SRV-405',
                'customer_name' => 'Praveen Chander',
                'mobile' => '+91 98414 91823',
                'appliance' => 'Daikin 2.0 Ton Inverter AC',
                'issue' => 'Outdoor fan motor abnormal sound & comprehensive servicing',
                'pincode' => '600096 (Perungudi, OMR)',
                'slot' => 'Completed Yesterday',
                'fee' => 199,
                'status' => 'Completed & Verified',
                'technician' => 'Senthil M. (ID #910)',
            ],
        ];
    }
}
