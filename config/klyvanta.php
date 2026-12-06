<?php
return [
 'company' => env('SITE_COMPANY', 'Klyvanta Solution Pvt Ltd'),
 'tagline' => env('SITE_TAGLINE', 'Complete AC & HVAC Solutions'),
 'phone' => env('SITE_PHONE', '+91 88825 27986'),
 'phone_digits' => env('SITE_PHONE_DIGITS', '918882527986'),
 'additional_phones' => [
  [
   'number' => env('SITE_ADDITIONAL_PHONE_1', '+91 99909 65184'),
   'digits' => env('SITE_ADDITIONAL_PHONE_1_DIGITS', '919990965184'),
  ],
  [
   'number' => env('SITE_ADDITIONAL_PHONE_2', '+91 95604 04881'),
   'digits' => env('SITE_ADDITIONAL_PHONE_2_DIGITS', '919560404881'),
  ],
 ],
 'whatsapp' => env('SITE_WHATSAPP', '918882527986'),
 'email' => env('SITE_EMAIL', 'klyvantasolutionpvtltd@gmail.com'),
 'address' => env('SITE_ADDRESS', 'Registered Office: F3/B/7 SDV Lakkarpur, Gurukul Indraprashtha, Faridabad Haryana - 121003'),
 'working_hours' => env('SITE_WORKING_HOURS', 'Mon - Sat, 9:00 AM - 7:00 PM'),
 'contact_services' => [
  'Split / window AC',
  'Ductable AC',
  'VRF / VRV system',
  'Chiller',
  'Electrical work',
  'AMC / maintenance',
  'Other',
 ],
 'social' => ['facebook'=>'#','pinterest'=>'#','instagram'=>'#','linkedin'=>'#'],
 'services' => [
  [
    "❄️",
    "Split and window AC",
    "Supply, installation and relocation of split, window, cassette and tower ACs for homes and offices."
  ],
  [
    "🏢",
    "Ductable AC",
    "Concealed ducted cooling with neat ceiling finish and even air distribution."
  ],
  [
    "🌀",
    "VRF / VRV systems",
    "One outdoor unit serving many indoor units. Efficient and flexible for buildings."
  ],
  [
    "🏭",
    "Chillers and plants",
    "Air-cooled and water-cooled chiller systems for commercial and industrial loads."
  ],
  [
    "🌬️",
    "Ventilation and fresh air",
    "Basement, kitchen and exhaust ventilation for healthy, safe indoor air."
  ],
  [
    "🧪",
    "Air purifiers and clean rooms",
    "Improve indoor air quality with duct-mounted purification and clean-air rooms."
  ],
  [
    "🧊",
    "Cold storage",
    "Design and installation of cold rooms and deep-freeze systems."
  ],
  [
    "⚡",
    "Electrical work",
    "Wiring, panels, power supply for AC loads and complete electrical installation."
  ],
  [
    "🛠️",
    "AMC and repair",
    "Annual maintenance, gas refilling, breakdown repair and spare parts support."
  ]
],
 'why' => [
  [
    "Certified team",
    "Trained technicians who follow proper installation standards."
  ],
  [
    "Single-window service",
    "AC and electrical work handled by one accountable team."
  ],
  [
    "Transparent pricing",
    "Clear quotes with no surprise charges."
  ],
  [
    "Quick response",
    "Fast support for breakdowns and service calls."
  ],
  [
    "Energy efficient",
    "Right-sized systems that keep power bills in check."
  ],
  [
    "Warranty and support",
    "Backed by warranty and maintenance plans."
  ]
],
 'industries' => [
  "Homes and apartments",
  "Offices",
  "Shops and showrooms",
  "Restaurants and cafes",
  "Hotels and banquets",
  "Hospitals and clinics",
  "Factories and warehouses",
  "Schools and institutes"
],
];
