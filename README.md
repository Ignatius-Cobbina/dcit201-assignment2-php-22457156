# dcit201-assignment2-php-22457156
- **Name:** Ignatius Ntow Cobbina Jnr
- **Student ID:** 22457156
- **Repository:** https://github.com/Ignatius-Cobbina/dcit201-assignment2-php-22457156

## How to Run Each Question
From the root of the repository, run:
- **Q1 (Encapsulation):** `php q1-encapsulation/index.php`
- **Q2 (Inheritance):** `php q2-inheritance/index.php`
- **Q3 (Polymorphism):** `php q3-polymorphism/index.php`
- **Q4 (Abstraction):** `php q4-abstraction/index.php`

---

## Question 1: Encapsulation
## Question 1: Encapsulation (`StudentRecord`)

### Output
```text
Added DCIT 201 (85): true
Added STAT 221 (76): true
Added MATH 223 (68): true
Rejected score above 100: false
Rejected duplicate course: false
Rejected bad format (dcit201): false
Course count: 3
Average score: 76.33
Grade for DCIT 201: A
Grade for STAT 221: B+
Grade for CBAS 210 (missing): N/A
Caught empty name error: Name cannot be empty.
Caught private $scores access error: Cannot access private property StudentRecord::$scores
Caught readonly $studentId error: Cannot modify readonly property StudentRecord::$studentId
```

### Reflection
`private` controls **visibility**—it prevents code outside the `StudentRecord` class from reading or modifying a property directly. `readonly` controls **mutability**—a property can be initialized once inside the constructor, after which PHP forbids changing it.

`$studentId` is `public readonly` because external code (like the faculty office system) should be allowed to *read* the student's ID without needing a getter, while ensuring the ID can never be altered after the record is created. `$scores`, on the other hand, must be `private` because it needs to be updated over time—keeping it private forces all changes to go through `addScore()`, where format, range (0–100), and duplicate checks are enforced.

---

## Question 2: Inheritance (`Product`, `FoodItem`, `ElectronicItem`, `SmartPhone`)

### Output
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-01-10
Milk Powder 900g (FD-002) - GHS 85.00 | Expires: 2027-06-30
HP Laptop Charger (EL-001) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy A17 (EL-002) - GHS 2800.00 | Warranty: 24 months | Storage: 128 GB
Is Jasmine Rice expired? Yes
Is Milk Powder expired? No
After 10% discount on phone:
Samsung Galaxy A17 (EL-002) - GHS 2520.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone instanceof Product: true
Parent class of SmartPhone: ElectronicItem
```

### Reflection
`SmartPhone` can use `$this->name` directly because `$name` is declared `protected` in `Product`, making it accessible to subclasses down the inheritance chain (`ElectronicItem` → `SmartPhone`). It cannot access `$this->sku` directly because `$sku` is declared `private` in `Product`, which restricts access strictly to `Product` itself (subclasses must use `$this->getSku()` instead).

When temporarily overriding `getSku()` in `FoodItem`, PHP produces this error:
```text
Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line 20
```
This happens because `getSku()` is marked `final` in `Product`, which explicitly locks its implementation so no subclass can redefine how a product's SKU is returned.

---

## Question 3: Polymorphism (`PaymentMethod` & `checkout()`)

### Output
```text
Paid GHS 200.00 via Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Paid GHS 200.00 via Card (**** 4321) | Fee: GHS 5.00 | Total: GHS 205.00
Paid GHS 200.00 via Cash | Fee: GHS 0.00 | Total: GHS 200.00
Paid GHS 200.00 via Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees across all methods: GHS 10.50
Caught invalid MoMo number: Phone number must be 10 digits starting with 0.
```

### Reflection
`checkout()` accepts any object typed as the `PaymentMethod` interface. When it calls `$method->getName()` and `$method->getFee($amount)`, PHP uses **polymorphism (dynamic dispatch)** to execute the version of those methods belonging to the actual object passed in at runtime—whether that's `MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`.

To support a new payment type like a gift voucher, I would only need to **add** a new class (e.g., `GiftVoucher`) that implements `PaymentMethod` and defines its own `getName()` and `getFee()` methods. I would **not need to change** the `checkout()` function or the `PaymentMethod` interface at all.

---

## Question 4: Abstraction (`ReportExporter`, `Exportable`, `Timestampable`)

### Output
```text
--- CSV Export ---
Student,Score,Grade
Ama Mensah,85,A
Kofi Boateng,72,B
Yaw Owusu,64,C
Total records: 3 | Generated on 2026-12-29

--- Markdown Export ---
# Lab 4 Scores

| Student | Score | Grade |
| --- | --- | --- |
| Ama Mensah | 85 | A |
| Kofi Boateng | 72 | B |
| Yaw Owusu | 64 | C |

Total records: 3 | Generated on 2026-12-29

Saved CSV to: output/lab-scores.csv
Saved Markdown to: output/lab-scores.md
Caught abstraction error: Cannot instantiate abstract class ReportExporter
```

### Reflection
`export()` is marked `final` in `ReportExporter` to enforce the **Template Method pattern**—it locks down the exact sequence of steps (build header from keys, format each row, append footer) so subclasses cannot accidentally break the export workflow. `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV vs. Markdown) formats text differently, forcing every concrete subclass to provide its own implementation.

Roles of each component:
- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that `saveReport()` relies on.
- **Abstract Class (`ReportExporter`):** Stores shared state (`\$title`, `$date`), implements the common export algorithm, and defines the abstract formatting hooks. - **Trait (`Timestampable`):** Provides horizontal code reuse (`stamp($date)`) that can be mixed into `ReportExporter` (or other unrelated classes) without forcing an inheritance relationship.

---
