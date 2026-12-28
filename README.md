DCIT 201 Assignment 2 – PHP

Student Information

* Full Name: Atiku Kausar Osman
* Student ID: 22450984
* Repository Name: dcit201-assignment2-php-22450984
* Repository Link: https://github.com/abbajallor6-ship-it/dcit201-assignment2-php-22450984

Introduction

This assignment demonstrates the four principles of Object-Oriented Programming (OOP) using PHP.

The four principles covered are:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in a separate folder with its own classes and test program.

⸻

QUESTION 1: ENCAPSULATION

Student Academic Record

How to run

cd q1-encapsulation
php index.php

Expected output

===== QUESTION 1: ENCAPSULATION =====
Student Name: Atiku Kausar Osman
Student ID: 22450984
Adding Valid Scores:
bool(true)
bool(true)
bool(true)
Testing Score Above 100:
bool(false)
Testing Duplicate Course:
bool(false)
Testing Invalid Course Code:
bool(false)
Course Count: 3
Average: 84.33
Individual Grades:
DCIT 201: A
MATH 223: B+
STAT 221: A
DCIT 205: N/A
Testing Empty Name:
Rejected: Name cannot be empty.
Testing Private Scores:
Access denied: [PHP private property access error]
Testing Readonly Student ID:
Modification denied: [PHP readonly property modification error]

Answers to README questions

1. Explain the difference between private and readonly.

Private is an access modifier that controls where a property can be accessed. A private property can only be accessed directly within the class where it is declared.

Readonly prevents a property from being modified after it has been initialized. A public readonly property can be accessed from outside the class but cannot be reassigned.

2. Why is studentId public and readonly while scores is private?

The studentId property is public so that other parts of the program can access the student’s ID. It is readonly to prevent the ID from changing after the record has been created.

The scores property is private to protect the student’s academic scores. Scores can only be added through the addScore() method, which validates the course code and score before storing them.

⸻

QUESTION 2: INHERITANCE

Campus Shop Products

How to run

cd q2-inheritance
php index.php

Expected output

===== QUESTION 2: INHERITANCE =====
Product Summaries:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-12-01
Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-12-31
Bluetooth Speaker (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy (SP-001) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB
Checking Food Expiry Dates:
Rice expired? Yes
Milk expired? No
Applying 10% Discount to Smartphone:
Samsung Galaxy (SP-001) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB
Inheritance Checks:
Is SmartPhone a Product? bool(true)
Direct Parent Class: ElectronicItem
Phone SKU: SP-001
Phone Price: GHS 4,050.00

Answers to README questions

1. Why can SmartPhone use $this->name but not $this->sku?

The name property is protected in the Product class. Protected properties can be accessed within the class and its subclasses.

The sku property is private. Private properties can only be accessed directly within the class where they are declared.

Therefore, SmartPhone can access name directly but cannot access sku directly. It can retrieve the SKU using the public getSku() method.

2. What happens when you try to override getSku() in FoodItem?

An error occurs because getSku() was declared final in the Product class.

Example error:

Fatal error: Cannot override final method Product::getSku()

The final keyword prevents subclasses from overriding the method.

Important implementation note:

The question states that getSummary() should be final in Product while also requiring FoodItem, ElectronicItem and SmartPhone to override it. These two requirements conflict in PHP.

I made getSummary() non-final in Product to allow the required subclass implementations. The getSku() and getPrice() methods remain final.

⸻

QUESTION 3: POLYMORPHISM

Checkout Payment Methods

How to run

cd q3-polymorphism
php index.php

Expected output

===== QUESTION 3: POLYMORPHISM =====
Payment: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Payment: Card ending in 3456 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Payment: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Payment: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50
Testing Invalid Mobile Money Number:
Rejected: Phone number must be 10 digits starting with 0.

Answers to README questions

1. Explain how checkout() produces different results for each payment object although its code never changes.

The checkout() function accepts any object that implements the PaymentMethod interface.

Each payment class provides its own implementation of getName() and getFee().

When checkout() calls these methods, PHP automatically executes the implementation belonging to the object passed to it.

This is an example of polymorphism because different objects respond differently to the same method calls.

2. What would you need to add to support a new payment type such as a gift voucher?

I would create a new GiftVoucher class that implements the PaymentMethod interface.

The class would implement getName() and getFee() according to the requirements of the gift voucher.

I would not need to change the existing checkout() function or the existing payment classes.

⸻

QUESTION 4: ABSTRACTION

Report Exporters

How to run

cd q4-abstraction
php index.php

Expected CSV report

Student,Course,Score
"Atiku Kausar Osman","DCIT 201","85"
"Abdul","STAT 221","78"
"Amina","MATH 223","92"
Total records: 3
Generated on [execution date]

Expected Markdown report

# Student Academic Report
| Student | Course | Score |
| --- | --- | --- |
| Atiku Kausar Osman | DCIT 201 | 85 |
| Abdul | STAT 221 | 78 |
| Amina | MATH 223 | 92 |
Total records: 3
Generated on [execution date]

Generated files

The program saves both reports in the output folder:

* output/student-report.csv
* output/student-report.md

Answers to README questions

1. Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final because the overall exporting process should remain the same for every exporter.

It collects the column names, processes each row and generates the footer.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting rules.

For example, CSV separates values with commas, while Markdown uses a table format.

2. Compare the roles of the interface, abstract class and trait.

Interface – Exportable

The interface defines the methods that implementing classes must provide. In this assignment, it requires export() and getFileExtension().

Abstract class – ReportExporter

The abstract class provides shared functionality and structure. It implements the common exporting process and leaves the formatting methods for subclasses.

Trait – Timestampable

The trait provides reusable functionality. It contains the stamp() method, which generates the report timestamp.

⸻

AI TOOL DECLARATION

I used ChatGPT as an AI tool to assist with understanding the assignment requirements, identifying possible errors and explaining the four principles of Object-Oriented Programming.

I reviewed the code and used the test programs to understand how the classes, properties, methods, interfaces and functions work.

⸻

CONCLUSION

This assignment demonstrates the four principles of Object-Oriented Programming using PHP.

Encapsulation protects data, inheritance promotes code reuse, polymorphism allows different objects to respond to common method calls and abstraction separates common functionality from implementation details.