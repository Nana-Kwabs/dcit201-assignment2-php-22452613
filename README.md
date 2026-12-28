# dcit201-assignment2-php-22452613

# DCIT 201 – Assignment 2: Object-Oriented Programming in PHP 8

Name: Nana Kwabena Tenkorang Abrah Danquah
Student ID: 22452613
Course: DCIT 201 – Programming I
GitHub Repository: https://github.com/Nana-Kwabs/dcit201-assignment2-php-22452613.git 

## Overview
This repository contains solution codes for Assignment 2, demonstrating Object-Oriented Programming principles in PHP across the four modules: Encapsulation, Inheritance, Polymorphism, and Abstraction.

## Project Structure
q1-encapsulation folder contains StudentRecord class and index.php test script
q2-inheritance folder contains Product hierarchy (FoodItem, ElectronicItem, SmartPhone) and index.php
q3-polymorphism folder contains Network enum, PaymentMethod interface, payment classes, and index.php q4-abstraction folder contains Exportable interface, Timestampable trait, ReportExporter hierarchy, and index.php
output file contains Generated lab_scores.csv and lab_scores.md files
README.md file contains project documentation

## How to Run
- Navigate into each question folder from the terminal and run `php index.php`:
 bash
  cd q1-encapsulation && php index.php
  cd q2-inheritance && php index.php
  cd q3-polymorphism && php index.php
  cd q4-abstraction && php index.php


## Question 1: Encapsulation (`StudentRecord`)

### Test Output
=== Q1: Student Academic Record Test ===

[PASS] Invalid ID rejected: Student ID must be exactly 8 digits.
Created Record -> ID: 10987654, Name: Ama Boateng
Initial Average: 0

Adding DCIT 201 (85.5): Added
Adding DCIT 203 (76.0): Added
Adding MATH 223 (62.0): Added

Adding DCIT 205 (105.0 - >100): Rejected
Adding DCIT 201 (90.0 - duplicate): Rejected
Adding dcit 207 (70.0 - bad format): Rejected

Course Count: 3
Average Score: 74.5
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 201 (not added): N/A

[PASS] Empty name rejected: Name cannot be empty.
[PASS] Private property access blocked: Cannot access private property StudentRecord::$scores
[PASS] Readonly property modification blocked: Cannot modify readonly property StudentRecord::$studentId


### Reflection
-Difference between `private` and `readonly`: A `private` property can only be read or modified from inside the defining class. A `readonly` property can be initialized once (typically in the constructor) and cannot be modified afterward, though if declared `public readonly`, external code can read it freely.
-Why `$studentId` is `public readonly` while `$scores` is `private`: External code needs direct read access to the student ID without needing a getter, while `readonly` guarantees immutability. `$scores` must stay `private` so external code cannot insert invalid grades, overwrite scores, or bypass `addScore()` validation.


## Question 2: Inheritance (`Campus Shop Products`)

### Test Output
=== Q2: Campus Shop Products Test ===

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Is FD-001 expired on 2026-12-24? No

Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-10-01
Is FD-002 expired on 2026-12-24? Yes

Electric Kettle (EL-101) - GHS 250.00 | Warranty: 12 months

Before discount:
Samsung Galaxy A55 (SP-201) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB
After 10% discount:
Samsung Galaxy A55 (SP-201) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

Is SmartPhone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

### Reflection
-why `SmartPhone` can use `$this->name` but not `$this->sku`: `$name` is `protected` in `Product`, granting access to all subclasses. `$sku` is `private` in `Product`, so only `Product` can access it directly; subclasses must call `$this->getSku()`.
- Trying to override `getSku()` in `FoodItem`: PHP produces `Fatal error: Cannot override final method Product::getSku()` because `final` locks the method implementation against subclass overrides.


## Question 3: Polymorphism (`Checkout Payment Methods`)

### Test Output
=== Q3: Checkout Payment Methods Test ===

Method: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 0366 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees Across All Methods: GHS 10.50

[PASS] Invalid mobile money number rejected: Phone number must be 10 digits starting with 0.

### Reflection
- How `checkout()` gives different results without changing its code: `checkout()` type-hints the `PaymentMethod` interface. At runtime, PHP uses dynamic dispatch to execute the `getName()` and `getFee()` methods belonging to whichever implementing object is passed in.
- Supporting a new payment type (e.g., `GiftVoucher`): Add a new class `GiftVoucher implements PaymentMethod` defining `getName()` and `getFee()`. Neither `PaymentMethod` nor `checkout()` needs any modification.


## Question 4: Abstraction (`Report Exporters`)

### Test Output
=== Q4: Report Exporters Test ===

--- CSV Output ---
StudentID,Name,Course,Score
10987654,Ama Boateng,DCIT 201,85.5
10987655,Kofi Mensah,DCIT 201,74
10987656,Esi Owusu,DCIT 201,91
Total records: 3 | Generated on 2026-12-24

--- Markdown Output ---
# DCIT 201 Lab Scores

| StudentID | Name | Course | Score |
| --- | --- | --- | --- |
| 10987654 | Ama Boateng | DCIT 201 | 85.5 |
| 10987655 | Kofi Mensah | DCIT 201 | 74 |
| 10987656 | Esi Owusu | DCIT 201 | 91 |

*Total records: 3 | Generated on 2026-12-24*

Saved CSV report to: output/lab_scores.csv
Saved Markdown report to: output/lab_scores.md

[PASS] Abstract class instantiation blocked: Cannot instantiate abstract class ReportExporter

### Reflection
- Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`: `export()` enforces the fixed Template Method sequence (`header -> rows -> footer`) so subclasses cannot alter the algorithm. `formatHeader()` and `formatRow()` are `abstract` so each exporter must define its own format-specific rendering.
- Role Comparison:
  - Interface (`Exportable`): Defines a pure public contract and gives unrelated classes a shared type for type-hinting (e.g., in `saveReport()`).
  - Abstract Class (`ReportExporter`): Holds shared state (`$title`, `$date`) and shared workflow logic while delegating format-specific steps to subclasses.
  - Trait (`Timestampable`): Reuses standalone helper methods (`stamp()`) across classes without consuming single inheritance or changing class types.


## AI Usage Disclosure
In accordance with course guidelines, I used Gemini AI assistant as a learning aid to clarify PHP OOP concepts, troubleshoot compiler errors, and review project structure.