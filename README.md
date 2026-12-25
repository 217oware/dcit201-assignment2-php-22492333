# dcit201-assignment2-php-22492333
NANA KWAME OWARE GYEKYE
22492333
https://github.com/217oware/dcit201-assignment2-php-22492333.git


## Q1 - Encapsulation

### How to Run

From the project root in PowerShell, run:

```powershell
& "C:\xampp\php\php.exe" ".\q1- encapsulation\index.php"
```

### Output

```text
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
```

### Explanation

`private` controls access: a private property can only be accessed inside its class. `readonly` prevents reassignment after a property has been initialized.

`$studentId` is public and readonly, so it can be read outside the class but cannot be changed. `$scores` is private so that scores can only be managed through class methods such as `addScore()`, which validates them.