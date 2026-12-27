# dcit201-assignment2-php-22447916
Student ID: 22447916
Student Name:GBLI CHRISTIAN TETTEH

https://github.com/Christian185651/dcit201-assignment2-php-22447916.git
i used AI to understand the concept fo the questions and how to code them
## EXPECTED OUTPUT
## q1-encapsulation
ADDING VALID SCORES
bool(true)
bool(true)
bool(true)
bool(true)

TESTING INVALID INPUTS
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course format: bool(false)
Negative score: bool(false)

Total Courses: 4
Average Score: 70.25

COURSE GRADES
DCIT 201: A
DCIT 203: B+
MATH 121: C+
STAT 111: D
DCIT 209: N/A

TESTING NAME CHANGE
Updated Name: Christian Mensah

TESTING EMPTY NAME
Error: Student name cannot be empty.

TESTING PRIVATE SCORES
Error: Cannot access private property StudentRecord::$scores

TESTING READONLY STUDENT ID
Error: Cannot modify readonly property StudentRecord::$studentId

TESTING INVALID STUDENT ID
Error: Student ID must contain exactly 8 digits.

TESTING EMPTY RECORD
Course Count: 0
Average: 0



## Description

This project implements a Student Academic Record system using object-oriented programming in PHP.

The system demonstrates encapsulation by protecting student information and course scores from unauthorized modification.

## Difference Between Private and Readonly

## Private
A private property can only be accessed directly within the class in which it is declared.

For example:
private array $scores = [];
This prevents external code from directly modifying student scores.
Scores can only be added through the addScore() method, which validates the course code and score.

## Readonly

A readonly property can only be initialized once and cannot be modified afterward.
For example:
public readonly string $studentId;
 Once the student ID has been initialized, its value cannot be changed.

## Why is studentId public and readonly?

The student ID is public because other parts of the program may need to read it.

It is readonly because a student's identification number should remain unchanged after the record is created.

This ensures that the student's identity remains consistent.

## Why is scores private?
The scores array is private to prevent unauthorized modification.
If the scores were public, external code could add invalid scores or overwrite existing scores without validation.
Making the scores private ensures that all additions go through the addScore() Method


## q2-inheritance
PRODUCT SUMMARIES

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-06-15
Milo 400g (FD-002) - GHS 65.00 | Expiry Date: 2027-12-31
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,200.00 | Warranty: 12 months | Storage: 128GB

FOOD EXPIRY TEST

Jasmine Rice expired? bool(true)
Milo expired? bool(false)

SMARTPHONE DISCOUNT TEST

Before Discount:
Samsung Galaxy (SP-001) - GHS 3,200.00 | Warranty: 12 months | Storage: 128GB

After 10% Discount:
Samsung Galaxy (SP-001) - GHS 2,880.00 | Warranty: 12 months | Storage: 128GB

INHERITED METHODS

Phone SKU: SP-001
Phone Price: GHS 2880

INHERITANCE TEST

Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
Immediate Parent Class: ElectronicItem

INVALID DISCOUNT TEST

Error: Discount must be between 0 and 100.



## Testing the Final Method 
public function getSku(): string
{
    return "NEW-SKU";
}

PHP produced an error:

Fatal error: Cannot override final method Product::getSku()

The getSku() method in Product was declared as:
final public function getSku(): string
The final keyword prevents subclasses from overriding the method.
Therefore, FoodItem cannot redefine getSku().


## Why Can SmartPhone Access $this->name but Not $this->sku?
The $name property is declared as:
protected string $name;
Protected properties can be accessed within the class where they are declared and its subclasses.
Since SmartPhone inherits from ElectronicItem, which inherits from Product, it can access $this->name.

However, $sku is declared as:
private string $sku;
Private properties can only be accessed directly within the class that declares them.
Therefore, SmartPhone cannot directly access the private $sku property of Product.

Instead, it must use:
$this->getSku();
This method is public and inherited from Product.
Why Can't FoodItem Override getSku()?
The getSku() method is declared as final in the Product class.
final public function getSku(): string

When an attempt is made to override it in FoodItem, PHP produces a fatal error:
Fatal error: Cannot override final method Product::getSku()

This happens because the final keyword prevents child classes from changing the implementation of the method.

## Why Is applyDiscount() Defined Only in Product
The applyDiscount() method is defined in the parent class because all products can receive discounts.
Through inheritance, FoodItem, ElectronicItem, and SmartPhone can use the method without rewriting it.

This promotes code reuse and reduces duplication.


## Q3-POLYMORPHISM

# OUTPUT
Amount: GHS 200.00
Payment Method: MTN Mobile Money
Fee: GHS 2.00
Total: GHS 202.00
--------------------------
Amount: GHS 200.00
Payment Method: Card ending in 3456
Fee: GHS 5.00
Total: GHS 205.00
--------------------------
Amount: GHS 200.00
Payment Method: Cash Payment
Fee: GHS 0.00
Total: GHS 200.00
--------------------------
Amount: GHS 200.00
Payment Method: GCB Bank Transfer
Fee: GHS 3.50
Total: GHS 203.50
--------------------------
Total Fees: GHS 10.50

Testing Invalid Mobile Money Number:
Error: Invalid mobile money number

## How does checkout() produce different results without changing its code?

The checkout() function uses polymorphism through the PaymentMethod interface.
All four payment classes implement the same interface and provide their own implementations of getName() and getFee().
When an object is passed to checkout(), PHP automatically calls the methods belonging to that particular object.

## For example:
MobileMoney calculates a 1% fee.
CardPayment calculates a 2.5% fee.
CashPayment returns zero fees.
BankTransfer returns a fixed fee of GHS 3.50.
Therefore, the same checkout() function produces different results depending on the payment object received.
No conditional statements are required to identify the object's class.

## How can a gift voucher be added?
To support a new payment type, we would create a class called GiftVoucher that implements the PaymentMethod interface.

## The new class must implement:
getName(): string
getFee(float $amount): float
We would then create a GiftVoucher object and pass it to checkout().


## We would not need to change
The PaymentMethod interface.
The checkout() function.
Any of the existing payment classes.

This demonstrates polymorphism and the Open/Closed Principle, where new functionality can be added without modifying existing code.


## ABSTRACTION
## Why is export() final?
The export() method is declared final because it defines the common process followed by all report exporters.
Every exporter must:
Generate a header.
Format the data rows.
Generate a footer.

Declaring export() as final prevents subclasses from changing this process.
This ensures that all exporters follow the same report-generation structure.

## Why are formatHeader() and formatRow() abstract?
The methods formatHeader() and formatRow() are abstract because different exporters require different formatting.
For Instance:

CsvExporter separates values using commas.
MarkdownExporter formats data using Markdown table syntax.

Declaring these methods abstract forces each concrete exporter to provide its own implementation.

## Difference Between Interface, Abstract Class and Trait

1. Interface (Exportable)

The interface defines a contract that all exporters must follow.
It requires the methods:
export()
getFileExtension()

2. Abstract Class (ReportExporter)

The abstract class provides common properties and functionality shared by all exporters.
It stores the report title and date and controls the report-generation process.
It also declares abstract methods that subclasses must implement.

3. Trait (Timestampable)
The trait provides reusable functionality.
Its stamp() method generates a timestamp message that can be used by different classes.

##  Conclusion

This project demonstrates abstraction by separating the common report-generation process from the specific formatting required by different file types.

The interface defines the required behavior, the abstract class provides shared functionality, and the trait provides reusable timestamp functionality.