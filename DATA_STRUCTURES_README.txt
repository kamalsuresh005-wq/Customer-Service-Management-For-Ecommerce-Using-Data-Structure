# Data Structure Mapping for ShopEase System

## Current PHP Implementation → C Data Structures

### 1. LINKED LIST (Customers)
**Purpose:** Store customer records sequentially
**Current PHP:** `data/customers.json` array
**C Implementation:** Linked List of Customer structs

```c
// Customer Node Structure
struct Customer {
    int id;
    char name[50];
    char phone[15];
    char address[100];
    char status[10]; // "Active"/"Inactive"
    struct Customer* next;
};

// Operations needed:
// - Add new customer (append to list)
// - Search customer by ID
// - Display all customers
// - Delete customer (mark as inactive)
```

### 2. QUEUE (Service Requests/Complaints)
**Purpose:** Handle complaints in FIFO order (First In, First Out)
**Current PHP:** `data/complaints.json` array with queue positions
**C Implementation:** Queue using Linked List

```c
// Complaint Node Structure
struct Complaint {
    char ticket[20];
    int customerId;
    char customerName[50];
    char type[30]; // "Complaint", "Review", etc.
    char priority[10]; // "High", "Medium", "Low"
    char description[200];
    char status[10]; // "Pending", "Resolved"
    struct Complaint* next;
};

// Queue Operations needed:
// - Enqueue (add complaint to queue)
// - Dequeue (resolve complaint - FIFO)
// - Display queue status
// - Search by ticket/customer ID
```

### 3. STACK (Optional - for undo operations)
**Purpose:** Store temporary operations for undo functionality
**Current PHP:** Not implemented (could be added)
**C Implementation:** Stack for recent operations

```c
// Stack for undo operations
struct StackNode {
    char operation[50]; // "ADD_CUSTOMER", "ADD_COMPLAINT", etc.
    int recordId;
    struct StackNode* next;
};

// Stack Operations:
// - Push (add operation)
// - Pop (undo last operation)
// - IsEmpty (check if stack empty)
```

## How the Current System Maps to C Implementation

### Customer Registration Flow:
1. **PHP:** Form → `saveCustomer()` → JSON array
2. **C:** Form → Linked List append → Customer node added

### Complaint Logging Flow:
1. **PHP:** Form → `saveComplaint()` → JSON array + queue position
2. **C:** Form → Queue enqueue → Complaint added to service queue

### Records Display Flow:
1. **PHP:** `records.php` → Read JSON → Display table
2. **C:** Traverse Linked List + Queue → Display records

## C Program Menu Structure (Based on Current System)

```
ShopEase Customer Service System
================================
1. Add New Customer (Linked List)
2. View All Customers (Linked List traversal)
3. Search Customer by ID (Linked List search)
4. Add Complaint to Queue (Queue enqueue)
5. View Service Queue (Queue display)
6. Process Next Complaint (Queue dequeue)
7. View All Complaints (Queue traversal)
8. Exit

Data Structures Used:
- Linked List: Customer management
- Queue: Service request processing (FIFO)
- Stack: Undo operations (optional)
```

## Key Differences: PHP vs C Implementation

| Operation | PHP (Current) | C (Your Project) |
|-----------|---------------|------------------|
| Storage | JSON files | Memory (Linked List/Queue) |
| Persistence | File system | No persistence (in-memory only) |
| Display | HTML tables | Console output |
| Search | Array iteration | Linked List traversal |
| Queue | Array with positions | Proper Queue data structure |

The PHP system simulates what your C program should do, but uses files for persistence since web browsers can't maintain memory between requests.</content>
<parameter name="filePath">c:\ds4\DATA_STRUCTURES_README.md