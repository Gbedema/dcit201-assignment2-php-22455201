# DCIT 201 Assignment 2 – PHP

- Student Name: Nyamaah Ronald
- Student ID: 22455201
- Course: DCIT 201
- Assignment: Assignment 2 – PHP
https://github.com/Gbedema/dcit201-assignment2-php-22455201.git
## Project Description
This project is part of the DCIT 201 PHP Assignment 2. It demonstrates the four main principles of Object-Oriented Programming (OOP) using PHP: Encapsulation, Inheritance, Polymorphism, and Abstraction.
Each question is organized in a separate folder and contains PHP classes and test programs to demonstrate the concepts.
## Project Structure
DCIT201-Assignment2-PHP/
│
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
└── README.md
## How to Run the Programs

Make sure PHP is installed on your computer.

Open the terminal in the project folder and enter the relevant question folder before running its program.

### Question 1 – Encapsulation
```powershell
cd q1-encapsulation
php index.php
```

### Question 2 – Inheritance
```powershell
cd q2-inheritance
php index.php
```

### Question 3 – Polymorphism
```powershell
cd q3-polymorphism
php index.php
```

### Question 4 – Abstraction
```powershell
cd q4-abstraction
php index.php
```
## Program Outputs

### Question 1 – Encapsulation
```text
Name: 'Ama Mensah'
Average with no scores: 0.0
Add DCIT 201, 85: true
Add DCIT 203, 72.5: true
Add MATH 223, 48: true
Add score 105 (should fail): false
Add score -1 (should fail): false
Add duplicate DCIT 201 (should fail): false
Add dcit201 (should fail): false
Score for DCIT 201: 85.0
Course count: 3
Average: 68.5
Grade for DCIT 201: 'A'
Grade for DCIT 203: 'B'
Grade for MATH 223: 'E'
Grade for UGRC 110: 'N/A'
Caught: Student ID must be exactly 8 digits
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```
### Question 2 – Inheritance
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
Caught: Discount must be from 0 to 100
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```
### Question 3 – Polymorphism
```text
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```
### Question 4 – Abstraction
```text
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Quaye,64
Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Quaye | 64 |

Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```
## Explanations and Answers
### Question 1 – Encapsulation
-The student ID has no setter because it is declared as readonly. This prevents it from being changed after the student record is created and helps maintain the student's identity.
-The scores are stored as a private property to protect them from direct access and modification. This ensures that scores can only be added through the addScore() method, which checks that the scores are valid.
-If the scores were public, other people could access and change them directly. This could lead to incorrect scores, unauthorized changes, and loss of privacy in the student's academic record.

### Question 2 – Inheritance
-The SmartPhone class can access the $name property because it is declared as protected in the Product class. Protected properties can be accessed by child classes. However, it cannot access the $sku property directly because it is declared as private. Private properties can only be accessed within the class where they are declared.
-The getSku() method is declared as final in the Product class. This prevents child classes such as FoodItem from overriding it. If we try to override this method, PHP produces an error because final methods cannot be overridden.
**Error produced when trying to override getSku():**

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

**Explanation:**

This error occurs because the getSku() method is declared as final in the Product class. PHP does not allow child classes such as FoodItem to override final methods.

### Question 3 – Polymorphism
-The checkout() function accepts any payment method that implements the PaymentMethod interface. Each payment class provides its own implementation of the getName() and getFee() methods. This allows checkout() to produce different results for each payment method without changing its code. This is an example of polymorphism.
-To support a new payment method such as a Gift Voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface. The class would provide its own getName() and getFee() methods. The checkout() function would not need to be changed because it already accepts any object that implements the interface.

### Question 4 – Abstraction
-The export() method is declared final to ensure that all report exporters follow the same export process. The formatHeader() and formatRow() methods are abstract because each child class must provide its own implementation for formatting the report. This allows different exporters to produce different formats while following the same general structure.
-An interface defines the methods that a class must implement. An abstract class provides a common structure and shared functionality for its child classes. A trait allows reusable methods to be shared across different classes without using inheritance. In this assignment, the interface defines the export requirements, the abstract class provides the common reporting process, and the trait provides the timestamp functionality.

## AI Tool Usage

I used ChatGPT to explain PHP and Object-Oriented Programming concepts, help me understand error messages, and guide me through debugging. I also used it to clarify my explanations in the README.