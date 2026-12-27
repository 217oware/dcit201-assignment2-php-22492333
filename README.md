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

From thee Terminal, run:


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

