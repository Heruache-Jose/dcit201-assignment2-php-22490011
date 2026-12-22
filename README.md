# DCIT 201 – Programming I
## Assignment 2: Object-Oriented Programming in PHP

**Student Name:** Joseph Nuakoh  
**Student ID:** 22490011  
**GitHub Repository:** https://github.com/Heruache-Jose/dcit201-assignment2-php-22490011

---

## 1. Project Overview

This project contains solutions to the four questions in DCIT 201 Assignment 2. It demonstrates the four major principles of Object-Oriented Programming (OOP):

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in a separate directory, with an `index.php` file used to test its functionality.

## 2. Project Structure

```text
dcit201-assignment2-php-22490011/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── index.php
│   └── output/
│       ├── student-report.csv
│       └── student-report.md
│
└── README.md
```

## 3. Requirements

- PHP 8.1 or later
- Git
- A terminal or command-line interface

## 4. How to Run the Programs

Open PowerShell in the project's root directory and execute the following commands.

### Question 1 – Encapsulation

```powershell
php .\q1-encapsulation\index.php
```

### Question 2 – Inheritance

```powershell
php .\q2-inheritance\index.php
```

### Question 3 – Polymorphism

```powershell
php .\q3-polymorphism\index.php
```

### Question 4 – Abstraction

```powershell
php .\q4-abstraction\index.php
```

---

# 5. Question 1 – Encapsulation

## Implementation

The `StudentRecord` class demonstrates encapsulation by controlling access to student information and academic scores.

The class uses:

- A public readonly student ID.
- A private student name.
- A private scores array.
- Public methods for setting and retrieving information.
- Validation to prevent invalid scores, duplicate courses, and incorrectly formatted course codes.

## Explanation: Private vs Readonly

A private property can only be accessed directly within the class where it is declared. This protects the scores array from unauthorized modification.

A readonly property can be assigned only once, normally during object construction, and cannot be changed afterwards.

The student ID is public readonly because it should be accessible for reading but should not be changed after the object is created.

The scores array is private because scores must be added and managed through validated methods such as `addScore()`.

## Sample Output

```text
STUDENT ACADEMIC RECORD
Student ID: 22490011
Student Name: Joseph Nuakoh

ADDING COURSE SCORES
DCIT 201: Accepted
MATH 121: Accepted
STAT 111: Accepted

INVALID SCORE TESTS
Score above 100: Rejected
Duplicate course: Rejected
Bad course code: Rejected

ACADEMIC SUMMARY
Number of courses: 3
Average score: 78.00

GRADES
DCIT 201: A
MATH 121: B+
STAT 111: B
DCIT 203: N/A

ENCAPSULATION TESTS
Empty name: Rejected
Private scores access: Blocked
Readonly student ID modification: Blocked
```

---

# 6. Question 2 – Inheritance

## Implementation

The inheritance question uses a parent class called `Product` and three related subclasses:

- `FoodItem`
- `ElectronicItem`
- `SmartPhone`

The subclasses inherit common product information and methods from the parent class.

The `SmartPhone` class extends `ElectronicItem`, which itself extends `Product`.

The `applyDiscount()` method is implemented in the parent class and inherited by the subclasses.

## Explanation: Protected vs Private Properties

The `$name` property is protected in the `Product` class. This allows subclasses, including `SmartPhone`, to access it directly.

The `$sku` property is private. Therefore, it can only be accessed directly inside the `Product` class.

A subclass cannot directly access a private property declared in its parent class. It must use an appropriate public method, such as `getSku()`.

## Final Method Explanation

The `getSku()` method is declared final in the `Product` class.

A final method cannot be overridden by a subclass.

If an attempt is made to override `getSku()` inside `FoodItem`, PHP produces a fatal error indicating that the final method cannot be overridden.

This prevents subclasses from changing the behaviour of that method.

## Sample Output

```text
PRODUCT INHERITANCE TESTS

PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-12-15
Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-06-30
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,200.00 | Warranty: 12 months | Storage: 256GB

EXPIRY TESTS
Jasmine Rice expired: Yes
Milk Powder expired: No

SMARTPHONE DISCOUNT
Before discount: Samsung Galaxy (SP-001) - GHS 3,200.00 | Warranty: 12 months | Storage: 256GB
After 10% discount: Samsung Galaxy (SP-001) - GHS 2,880.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE TESTS
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
ElectronicItem is a Product: Yes
```

---

# 7. Question 3 – Polymorphism

## Implementation

The polymorphism question uses a `PaymentMethod` interface to define a common structure for different payment methods.

The payment classes are:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

Each class implements the methods defined in the interface.

The `checkout()` function accepts any object implementing `PaymentMethod`.

## Explanation: Polymorphism

Polymorphism allows different classes to respond to the same method calls in their own ways.

In this assignment, the `checkout()` function accepts a `PaymentMethod` object without checking the specific payment class.

Each payment method calculates its own transaction fee through `getFee()` and provides its own name through `getName()`.

This makes the system flexible and easy to extend.

### Adding a Voucher Payment Method

A new `VoucherPayment` class could be created to implement the `PaymentMethod` interface.

It would provide its own `getName()` and `getFee()` methods.

The existing `checkout()` function would not need to be changed because it already accepts any class implementing the interface.

## Sample Output

```text
PAYMENT SYSTEM

Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

TOTAL FEES COLLECTED: GHS 10.50

INVALID MOBILE MONEY TEST
Invalid phone number rejected: Phone number must contain 10 digits and start with 0.
```

---

# 8. Question 4 – Abstraction

## Implementation

The abstraction question uses an interface, a trait, an abstract class, and two concrete exporter classes.

The components are:

- `Exportable` – defines the export contract.
- `Timestampable` – provides a reusable timestamp method.
- `ReportExporter` – an abstract class containing shared report-exporting functionality.
- `CsvExporter` – exports reports in CSV format.
- `MarkdownExporter` – exports reports in Markdown format.

The `saveReport()` function accepts any object implementing the `Exportable` interface and saves the report using the appropriate file extension.

## Explanation: Abstract vs Final Methods

An abstract method is declared without an implementation in the abstract class. Subclasses must provide their own implementation.

In this assignment, `formatHeader()` and `formatRow()` are abstract methods that require each exporter to define how its report should be formatted.

A final method has an implementation but cannot be overridden by subclasses.

The `export()` method is final so that all exporters follow the same overall export process.

## Roles of the Interface, Abstract Class and Trait

**Interface:** `Exportable` defines the methods that every exporter must provide. It establishes a common contract.

**Abstract class:** `ReportExporter` provides shared properties and functionality while requiring subclasses to implement specific formatting methods.

**Trait:** `Timestampable` provides a reusable `stamp()` method that can be included in a class without requiring inheritance.

## Sample Output

```text
CSV REPORT

Student ID,Name,Score
22490011,Joseph Nuakoh,85
22490012,Reagan Nuakoh,78
22490013,Bismark Nuakoh,92
Number of records: 3
Generated on 2026-12-22

MARKDOWN REPORT

# Student Performance Report

| Student ID | Name | Score |
| --- | --- | --- |
| 22490011 | Joseph Nuakoh | 85 |
| 22490012 | Reagan Nuakoh | 78 |
| 22490013 | Bismark Nuakoh | 92 |
Number of records: 3
Generated on 2026-12-22

SAVING REPORTS
CSV saved to: output/student-report.csv
Markdown saved to: output/student-report.md

ABSTRACT CLASS TEST
ReportExporter cannot be instantiated directly.
```

## Generated Files

The program generates two report files inside the `q4-abstraction/output/` directory:

- `student-report.csv`
- `student-report.md`

---

# 9. AI Use Declaration

AI assistance was used to help understand OOP concepts, plan the implementation, troubleshoot programming errors, and review explanations.

The code was reviewed, tested, and adapted in the local development environment. The final implementation and outputs were checked by running the PHP programs.

---

## 10. Conclusion

This assignment demonstrates the practical application of the four major principles of Object-Oriented Programming in PHP.

Through the four questions, the project demonstrates data protection, code reuse, flexible method behaviour, and the use of interfaces and abstract classes to build maintainable software.