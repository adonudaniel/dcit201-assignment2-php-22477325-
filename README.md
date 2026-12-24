# dcit201-assignment2-php-22477325-
a.Xixeshi-Adonu Daniel 22477325
b.https://github.com/adonudaniel/dcit201-assignment2-php-22477325-.git
c.
### 	how to run each question; 
## Question1
Click on the assihgnment2 folder to open it
whiles in the folder open a new terminal and type in
"cd q1-encapsulation"and press enter to locate the file then type
"php index.php" to run the code

## Question2
Click on the assihgnment2 folder to open it
whiles in the folder open a new terminal and type in
"cd q2_encapsulation"and press enter to locate the file then type
"php index_q2.php" to run the code

## Question3
Click on the assihgnment2 folder to open it
whiles in the folder open a new terminal and type in
"cd q3_polymorphism"and press enter to locate the file then type
"php index_q3.php" to run the code

## Question4
Click on the assihgnment2 folder to open it
whiles in the folder open a new terminal and type in
"cd q4_abstraction"and press enter to locate the file then type
"php index_q4.php" to run the code



d.
### Question1 Output
Oba Spaghetti (OS-002) - GHS $140.00 | Expires: 2027-01-16
Ideal Milk (IM-004) - GHS $200.00 | Expires: 2026-12-18
Smart Watch360 (EW-0011) - GHS $210.00-Warranty: 9months
Tecno Spark 40 (ST-0890) - GHS $5400.00-Warranty: 12months-Storage: 512GB
Spaghetti Expired?No
Milk Expired?Yes
After 20percent discount 
Tecno Spark 40 (ST-0890) - GHS $4320.00-Warranty: 12months-Storage: 512GBis SmartPhone instanceof Product?Yes
The Parent class of SmartPhone is : ElectronicItem

### Question2 Output
Oba Spaghetti (OS-002) - GHS $140.00 | Expires: 2027-01-16
Ideal Milk (IM-004) - GHS $200.00 | Expires: 2026-12-18
Smart Watch360 (EW-0011) - GHS $210.00-Warranty: 9months
Tecno Spark 40 (ST-0890) - GHS $5400.00-Warranty: 12months-Storage: 512GB
Spaghetti Expired?No
Milk Expired?Yes
After 20percent discount 
Tecno Spark 40 (ST-0890) - GHS $4320.00-Warranty: 12months-Storage: 512GBis SmartPhone instanceof Product?Yes
The Parent class of SmartPhone is : ElectronicItem

### Question3 Output
Amount: GHS 200.00 | Payment Method: MTN Mobile Money (0593674189) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Payment Method: XXXXXXXXXXXX0366 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Payment Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Payment Method: GCB Bank | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees: GHS 10.50

Rejected invalid Mobile Money number: Phone number must be 10 digits starting with 0.


## Question4 Output
=== CSV EXPORT ===
2026-12-27
ID,Name,Score
13301,Ramzy Man,88
13302,Kwame Owusu,92
13303,Cynthia Ofori,79
Total records: 3 | Generated onCSCD 301 Lab Scores

=== MARKDOWN EXPORT ===
2026-12-27
| ID | Name | Score |
| --- | --- | --- |
| 13301 | Ramzy Man | 88 |
| 13302 | Kwame Owusu | 92 |
| 13303 | Cynthia Ofori | 79 |
Total records: 3 | Generated onCSCD 301 Lab Scores



e.
### Q1
Private:controls who can see or touch a property, whiles
readonly: locks its value so it can never be changed after it is first set
## why $studentId is public and readonly while $scores is private.
$studentId is public and readonly because a Students ID is safe to be viewed directly so one dont have to go through a getter method to be able to access it and also it is  readonly because of (data integrity),as StudentId is a unique Identifier(Primary Key) for the students which must not be duplicated or changed
whiles
$scores is private because student scores is a very sensiive data which must not be viewed and manipulated directly.Therefore must be kept private so outside code would not bypass addScore() and change the scores (We can say it is private because of data security)
### Q2
SmartPhone can use $this->name because it is been declared as protected in the parent class"Product" which means it can be accessed by subclasses too but
SmartPhone cannot use $this->sku because it is declared as private which means it cannot be used by other classes even sub-classes

Error: Cannot override final method Product::getSku()
Explaination:When the final keyword is used on a method it means no cubclass is allowed to change or override it
FootItem is a subclass of Product bso when it tries to overrides a final method in product it will throw in an error

### Q3
### How `checkout()` Gives Different Results Without Changing Its Code
The `checkout(PaymentMethod $method, float $amount)` function relies on **polymorphism** through the `PaymentMethod` interface.
 Because the parameter is type-hinted against the `PaymentMethod` interface rather than a specific class, `checkout()` only knows—and only cares—that whatever object it receives is guaranteed to have two methods: `getName()` and `getFee(float $amount)`.
 When `checkout()` calls `$method->getName()` and `$method->getFee($amount)`, PHP dynamically dispatches those calls to the actual class of the object passed in at runtime
 Because each class encapsulates its own rules, `checkout()` produces a different output for every payment type without needing `if`, `switch`, or `instanceof` checks.

 **What you would need to add:**
  A new class (e.g., `GiftVoucher implements PaymentMethod`) that defines its own `getName(): string` and `getFee(float $amount): float` methods (along with any properties/validation it may need)

  **What you would NOT need to change:**
  - The `checkout()` function itself will immediately work with `GiftVoucher` objects with zero edits.
  ### Q4
  • Why export() is final:
   The overall sequence of building a report (title → header → rows → footer) is fixed and must never change. Marking export() as final locks that workflow so no child class can accidentally override it
  • Why formatHeader() and formatRow() are abstract:
    Each output format writes headers and rows differently. Marking them abstract leaves the formatting details blank in the parent class and forces every child class to supply its own formatting rules.
    ## The role of Interface, Abstract class and Traits
    ### Interface: Exportable:
    it guarantees that any exporter passed into saveReport() has export() and getFileExtension(), without containing any code or state.
    ### Abstract class: ReportExporter:
    it procides a common shared template for subclasses
    Holds common properties ($title, $date), enforces the fixed final export() workflow, and declares abstract hooks (formatHeader(), formatRow()) for subclasses to customize.
   ### Trait: Timestampable
     it provided the reusabliblity behavior
    Supplies the standalone stamp() helper method so timestamp formatting can be mixed into ReportExporter (or any unrelated class) without needing inheritance.

    In summary the interface says what must be done, the abstract class provides how the common parts are done, and the trait provides a small reusable helper.

    f.
    AI tools were used to explain some concepts into detail which help to understand so as to provide better answers.Also AI was helpful in some debugging proccess during the testing face