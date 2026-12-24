# dcit201-assignment2-php-22477325-
a.Xixeshi-Adonu Daniel 22477325
b.https://github.com/adonudaniel/dcit201-assignment2-php-22477325-.git
c.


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