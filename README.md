# DCIT 201 Assignment 2 - PHP OOP

**Name:** Mershack Ababio Eyiram  
**Student ID:** 22451353  
**Public repository:** https://github.com/ababiomersharck-droid/dcit201-assignment2-php-22451353

## Running the programs

These programs use PHP 8.1 or newer. From the project folder, run each command in your terminal.

~~~text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
~~~

The examples below were run with PHP 8.3.38.

## Q1 - Encapsulation

The student ID is public so it can be read directly. It is readonly, so it cannot be changed after the constructor sets it. The scores are private, which means other code must use the record's methods to add or read scores. This lets the class reject invalid scores and duplicate courses.

The program also tries an empty name, direct access to the scores and a change to the ID. Each attempt is caught and reported.

Output

~~~text
Name: Mershack Ababio Eyiram
Empty average: 0
DCIT 201 (82): added
MATH 201 (74): added
STAT 201 (68): added
PHYS 201 (101): rejected
DCIT 201 (90): rejected
bad-code (50): rejected
Courses: 3
Average: 74.67
DCIT 201 grade: A
MATH 201 grade: B
STAT 201 grade: C+
NONE 000 grade: N/A
Empty name rejected: Name cannot be empty.
Private scores protected.
Readonly ID protected.
Invalid ID rejected.
~~~

## Q2 - Inheritance

SmartPhone inherits the protected name from Product, so it can access that property. The SKU is private to Product. A subclass can read it through getSku().

The question asks for a final getSummary() and also asks subclasses to extend it. Those two requirements conflict in PHP. I left getSummary() open for overriding and made getSku() and getPrice() final. This allows each product type to add its own details to the summary.

To see what happens when a subclass overrides getSku(), run this separate demonstration. It is meant to stop with a fatal error.

~~~text
php q2-inheritance/override-demo.php
~~~

Observed error

~~~text
Fatal error: Cannot override final method Product::getSku() in .\q2-inheritance\override-demo.php on line 9
~~~

The error occurs because a final method cannot be overridden in a subclass.

Output

~~~text
Milk (FD-001) - GHS 18.00 | Expires: 2026-01-01
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-12-31
Headphones (EL-001) - GHS 250.00 | Warranty: 12 months
Campus Phone (EL-002) - GHS 1500.00 | Warranty: 24 months | Storage: 128 GB
Milk expired: yes
Rice expired: no
Discounted: Campus Phone (EL-002) - GHS 1350.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone is Product: yes
SmartPhone parent: ElectronicItem
~~~

## Q3 - Polymorphism

Checkout receives a PaymentMethod and calls getName() and getFee() on it. Each payment class provides its own versions, so the same checkout function works with all four methods. To add a gift voucher, I would create a class that implements PaymentMethod and supplies those two methods. Checkout could stay as it is.

Output

~~~text
Amount: GHS 200.00 | Mobile Money MTN | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank transfer - Ghana Bank | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid phone rejected: Phone must be 10 digits starting with 0.
~~~

## Q4 - Abstraction

The interface defines what an exporter must provide. The abstract class keeps the shared export steps in one place and leaves the header and row formatting to each subclass. The trait supplies the stamp() method used in the footer.

Export is final so both exporters follow the same sequence. The formatting methods are abstract so CSV and Markdown can each choose how to display the data. The program also tries to create a ReportExporter directly and catches the error because abstract classes cannot be instantiated.

Output

~~~text
CSV
Student,Score
Ama,82
Kojo,74
Esi,91
"3 records | Generated on 2026-12-25"
Saved: output/lab-scores.csv
MD
# Lab Scores

| Student | Score |
| --- | --- |
| Ama | 82 |
| Kojo | 74 |
| Esi | 91 |

3 records | Generated on 2026-12-25
Saved: output/lab-scores.md
Abstract exporter cannot be instantiated.
~~~

The exported files are saved in q4-abstraction/output.

## AI use

I used ChatGPT to help me understand the PHP concepts and how the code works. I also used it to help develop and check the examples and explain the results.
