# dcit201-assignment2-php-22492333
NANA KWAME OWARE GYEKYE
22492333
https://github.com/217oware/dcit201-assignment2-php-22492333.git


## Q1 - Encapsulation

### How to Run

From the project root in the terminal, run:

& "C:\xampp\php\php.exe" ".\q1- encapsulation\index.php"


### Output

text
Added
Added
Courses: 2
Average: 78.75
Rejected score
Rejected duplicate
Rejected course code
DCIT 201 grade: A
DCIT 999 grade: N/A
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId

### Explanation

`private` controls access: a private property can only be accessed inside its class. `readonly` prevents reassignment after a property has been initialized.

`$studentId` is public and readonly, so it can be read outside the class but cannot be changed. `$scores` is private so that scores can only be managed through class methods such as `addScore()`, which validates them.



## Q2 - Inheritance

### How to Run

From the project root in the Terminal, run:


& "C:\xampp\php\php.exe" ".\q2 -inheritance\index.php"

### Output
Milk (FD-001) - GHS 5.00 - Expires: 2020-01-01
Jasmine Rice 5kg (FD-002) - GHS 120.00 - Expires: 2099-12-31
Laptop (EL-001) - GHS 4,500.00 - Warranty: 24 months
Phone (EL-002) - GHS 2,500.00 - Warranty: 12 months - Storage: 256 GB
Milk expired: Yes
Rice expired: No
Phone after discount: Phone (EL-002) - GHS 2,250.00 - Warranty: 12 months - Storage: 256 GB
Phone direct parent: ElectronicItem
Phone is a Product: Yes



### Explanation
Product::$name is protected and so subclasses like Smartphone can access it. Product::$sku is private and so subclasses cannot access it directly, they can read it through the public getSku() method.

getSku() is final, which means subclasses cannot override it. 

Error:
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\Admin\Documents\dcit201-assignment2-php-22492333\q2 -inheritance\FoodItem.php on line 32

This happens because final prevents child classes from replacing that method.


getSummary() is overridable so each product subclass can add its own details to the summarry


## Q3 - Polymorphism

### How to Run

From the project root in the terminal, run:


& "C:\xampp\php\php.exe" ".\q3 - polymorphism\index.php"

### Output

Mobile Money (MTN): amount GHS 200.00, fee GHS 2.00, total GHS 202.00
Card ending in 3456: amount GHS 200.00, fee GHS 5.00, total GHS 205.00
Cash: amount GHS 200.00, fee GHS 0.00, total GHS 200.00
Bank Transfer (GCB): amount GHS 200.00, fee GHS 3.50, total GHS 203.50
Total fees: GHS 10.50
Phone number must be 10 digits starting with 0.


### Explanation

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. It calls `getName()` and `getFee()` without checking which class the object belongs to. Each payment class provides its own implementation, so the same `checkout()` code produces the correct name and fee for each payment type.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` and add an instance of it to the payment methods array. I would not need to change the `checkout()` function.


## Q4 - Abstraction

### How to Run

From the project root in Terminal, run:


& "C:\xampp\php\php.exe" ".\q4 - abstraction\index.php"


### Output
CSV report:
Student,DCIT 201,DCIT 202
Ama Mensah,85,90
Kojo Asare,72,78
Esi Boateng,94,88
Records: 3
Generated on 2026-12-27

Markdown report:
# Lab Scores
| Student | DCIT 201 | DCIT 202 |
| --- | --- | --- |
| Ama Mensah | 85 | 90 |
| Kojo Asare | 72 | 78 |
| Esi Boateng | 94 | 88 |
Records: 3
Generated on 2026-12-27

Cannot instantiate abstract exporter: Cannot instantiate abstract class ReportExporter


The generated reports are saved as `q4 - abstraction/output/lab-scores.csv` and `q4 - abstraction/output/lab-scores.md`.

### Explanation

The `export()` method is final so every report uses the same process: format the header, format each row, and add the footer. The `formatHeader()` and `formatRow()` methods are abstract because each exporter must provide its own formatting for those parts.

The `Exportable` interface defines the methods an exporter must provide: `export()` and `getFileExtension()`. The abstract `ReportExporter` class implements that contract and shares the title, date, footer, and export workflow with its subclasses. The `Timestampable` trait provides the reusable `stamp()` method for adding the generation date.


AI STATEMENT: Yes I used AI tools in this assignment. I used them to check for errors, to compile code and to check whether the it was running properly.I also used them to explain the concepts used in this assignment.
