<?php
$usual_data = '[
    {
      "origin_airport_code": "MAA",
      "dest_airport_code": "DEL",
      "origin_airport_name": "Chennai",
      "dest_airport_name": "New Delhi",
      "adult": 1,
      "child": 0,
      "infant": 0,
      "date_departure": "2024-11-23",
      "time_departure": "17:00",
      "time_arrival": "19:45",
      "base_fare": 5525,
      "tax": 1158,
      "discount": 0,
      "cancellation_fee": "",
      "seats": "9",
      "trip_type": "O",
      "stops": 0,
      "return_stops": 0,
      "currency_type": "INR",
      "via_flights": [
        {
          "origin_airport_code": "MAA",
          "dest_airport_code": "DEL",
          "origin_airport_name": "Chennai",
          "dest_airport_name": "New Delhi",
          "origin_airport_details": {
            "airport_name": "Chennai International Airport",
            "city_name": "Chennai",
            "airport_code": "MAA",
            "country_code": "IN",
            "country_name": "India",
            "time_zone": "Asia/Kolkata",
            "offset": "+05:30"
          },
          "dest_airport_details": {
            "airport_name": "Indira Gandhi International Airport",
            "city_name": "New Delhi",
            "airport_code": "DEL",
            "country_code": "IN",
            "country_name": "India",
            "time_zone": "Asia/Kolkata",
            "offset": "+05:30"
          },
          "departure_terminal": "4",
          "arrival_terminal": "3",
          "departure_date": "2024-11-23",
          "arrival_date": "2024-11-23",
          "time_departure": "17:00",
          "time_arrival": "19:45",
          "meal_code": "",
          "mealAvailable": "",
          "cabin_class": "E",
          "trip_type": "O",
          "flight_number": "539",
          "airline_code": "AI",
          "airline_name": "Air India",
          "operating_airline_code": "AI",
          "operating_airline_name": "",
          "operating_flight_number": "",
          "faretypename": "Non-Refundable",
          "faretype_code": "NR",
          "baggage_allowance": {
            "HB": { "ADT": { "Weight": "7", "Unit": "KG" } },
            "CB": { "ADT": { "Weight": "15", "Unit": "KG" } }
          },
          "layover_time": "",
          "hopping_flight": [],
          "travel_time": "2h 45m",
          "total_time": "2h 45m",
          "fare_basic_code": { "adult": "TU1YXTII" },
          "transactionData": "eyJSQkQiOiJUIiwiYnJlYWtQb2ludCI6IlkiLCJjdXJyZW5jeUNvZGUiOiJJTlIiLCJvcmlnaW4iOiJNQUEiLCJkZXN0aW5hdGlvbiI6IkRFTCIsIkFEVENvdW50IjoxLCJDSERDb3VudCI6MCwiSU5GQ291bnQiOjAsImRhdGVUaW1lIjoiMjAyNC0xMC0xNyAxMjozOTozMiJ9",
          "productClass": "T",
          "fareFamilyCode": "Published fares"
        }
      ],
      "branded_fare_info": {
        "fare_family_code": "RP",
        "brand_name": "Published fares",
        "checkIn_baggage": "NA",
        "cabin_baggage": "NA",
        "refunds": "NA",
        "seat": "NA",
        "enrich_miles": "NA",
        "upgrade_with_miles": "NA",
        "meal": "NA",
        "child_discount": "NA",
        "exchange": "NA",
        "go_show": "NA",
        "lounge": "NA",
        "priority_checking": "NA",
        "priority_boarding": "NA",
        "priority_baggage": "NA",
        "travel_insurance": "NA"
      },
      "fareFamilyCode": "Published fares",
      "serviceAgent": {
        "agencyCode": "352",
        "airlineCode": "AI",
        "accountType": true,
        "pcc": "",
        "reservationCode": "AMADEUS",
        "subAgencyName": "Amadeus test supplier"
      },
      "RT_Fare": true,
      "passenger_fare": [
        {
          "passenger_type": "ADT",
          "base_fare": 5525,
          "tax": 1158,
          "old_base_fare": 0,
          "old_tax": 0,
          "discount": 0,
          "taxBreakUpDetails": [
            {
              "taxCode": "YR",
              "taxAmount": 170,
              "taxDescription": "Carrier Misc Fee"
            },
            {
              "taxCode": "IN",
              "taxAmount": 467,
              "taxDescription": "User Development Fee"
            },
            { "taxCode": "K3", "taxAmount": 285, "taxDescription": null },
            { "taxCode": "P2", "taxAmount": 236, "taxDescription": null }
          ]
        }
      ]
    }
]';

$decoded_data = json_decode($usual_data,true);

echo "<pre>";

print_r($decoded_data);





?>