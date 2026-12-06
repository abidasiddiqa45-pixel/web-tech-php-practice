<?php
$categories = ["All", "Programming", "Database", "Networking", "AI"];
$this_year  = (int) date("Y");
$per_page   = 3;

$books = [
    ["title" => "Learning PHP 8",                 "category" => "Programming", "year" => 2021],
    ["title" => "PHP and MySQL Web Development",  "category" => "Programming", "year" => 2016],
    ["title" => "Modern PHP Practices",           "category" => "Programming", "year" => 2019],
    ["title" => "Web Programming with PHP",       "category" => "Programming", "year" => 2012],
    ["title" => "JavaScript the Good Parts",      "category" => "Programming", "year" => 2008],
    ["title" => "Database System Concepts",       "category" => "Database",    "year" => 2019],
    ["title" => "MySQL Cookbook",                 "category" => "Database",    "year" => 2014],
    ["title" => "Computer Networking Basics",     "category" => "Networking",  "year" => 2020],
    ["title" => "TCP IP Illustrated",             "category" => "Networking",  "year" => 2011],
    ["title" => "Artificial Intelligence Basics", "category" => "AI",           "year" => 2022],
    ["title" => "Python for AI",                  "category" => "AI",           "year" => 2023],
];
