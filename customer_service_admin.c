/*
 * ================================================================
 *  ONLINE SHOPPING — Customer Service Management System
 *  For    : Admin Use Only
 *  Language: C
 *  Data Structures Used:
 *    - Linked List  → stores all customer records
 *    - Queue        → manages service requests (FIFO)
 *    - Stack        → tracks recent admin actions (LIFO)
 *  Project: First-Year Data Structures
 * ================================================================
 */

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

/* ================================================================
   SECTION 1 — CONSTANTS
   Simple fixed values used throughout the program.
   ================================================================ */

#define MAX_NAME    50
#define MAX_PHONE   20
#define MAX_ADDR   100
#define MAX_TEXT   200

/* ================================================================
   SECTION 2 — STRUCT DEFINITIONS
   A struct is like a "record card" that groups related data.
   ================================================================ */

/* ---------- Customer record (used in Linked List) ---------- */
typedef struct Customer {
    int  id;
    char name[MAX_NAME];
    char phone[MAX_PHONE];
    char address[MAX_ADDR];
    struct Customer *next;   /* points to the next customer in the list */
} Customer;

/* ---------- Complaint/Review record (simple linked list) --- */
typedef struct Complaint {
    int  complaintId;
    int  customerId;
    char customerName[MAX_NAME];
    char description[MAX_TEXT];
    char status[20];         /* "Pending" or "Resolved" */
    struct Complaint *next;
} Complaint;

/* ---------- Queue node (one service request) --------------- */
typedef struct QNode {
    int  customerId;
    char customerName[MAX_NAME];
    char issue[MAX_TEXT];
    struct QNode *next;
} QNode;

/* ---------- Queue structure (tracks front and rear) -------- */
typedef struct {
    QNode *front;
    QNode *rear;
    int    count;
} Queue;

/* ---------- Stack node (one recent admin action) ----------- */
typedef struct SNode {
    char actionType[30];     /* "DELETED_CUSTOMER" or "RESOLVED_COMPLAINT" */
    char details[MAX_TEXT];  /* short description of what was done */
    struct SNode *next;
} SNode;

/* ================================================================
   SECTION 3 — GLOBAL VARIABLES
   These live for the whole program. Think of them as the "master
   boards" that the admin reads and writes to.
   ================================================================ */

Customer  *custHead      = NULL;  /* head of customer linked list  */
Complaint *compHead      = NULL;  /* head of complaint linked list */
Queue      serviceQueue  = {NULL, NULL, 0};
SNode     *actionStack   = NULL;  /* top of the action stack       */

int nextCustId = 1001;   /* auto-increment customer IDs from 1001 */
int nextCompId = 1;      /* auto-increment complaint IDs from 1   */

/* ================================================================
   SECTION 4 — DISPLAY HELPERS
   Functions just for making the terminal look neat.
   ================================================================ */

void printDoubleLine() {
    printf("================================================================\n");
}

void printSingleLine() {
    printf("----------------------------------------------------------------\n");
}

void printHeader() {
    system("cls || clear");   /* clears the screen (works on Win & Linux/Mac) */
    printDoubleLine();
    printf("   SHOPEASE ADMIN  |  Customer Service Management System\n");
    printDoubleLine();
}

/* Pause until admin presses ENTER */
void pauseScreen() {
    printf("\n  Press ENTER to return to menu...");
    getchar();
    getchar();
}

/* Print one customer's full details */
void printCustomerDetails(Customer *c) {
    printf("  ┌─────────────────────────────────────────┐\n");
    printf("  │  Customer ID  : %-24d│\n", c->id);
    printf("  │  Name         : %-24s│\n", c->name);
    printf("  │  Phone        : %-24s│\n", c->phone);
    printf("  │  Address      : %-24s│\n", c->address);
    printf("  └─────────────────────────────────────────┘\n");
}

/* Print one complaint's full details */
void printComplaintDetails(Complaint *c) {
    printf("  ┌─────────────────────────────────────────┐\n");
    printf("  │  Complaint ID  : %-23d│\n", c->complaintId);
    printf("  │  Customer ID   : %-23d│\n", c->customerId);
    printf("  │  Customer Name : %-23s│\n", c->customerName);
    printf("  │  Status        : %-23s│\n", c->status);
    printf("  └─────────────────────────────────────────┘\n");
    printf("  Description: %s\n", c->description);
    printSingleLine();
}

/* ================================================================
   SECTION 5 — STACK OPERATIONS
   Stack = pile of plates. Last plate placed = first plate removed.
   We use it to remember the admin's last actions.
   ================================================================ */

/* Push a new action onto the top of the stack */
void stackPush(const char *actionType, const char *details) {
    SNode *newNode = (SNode *)malloc(sizeof(SNode));
    if (newNode == NULL) {
        printf("  [ERROR] Memory allocation failed!\n");
        return;
    }
    /* Copy the strings safely */
    strncpy(newNode->actionType, actionType, sizeof(newNode->actionType) - 1);
    strncpy(newNode->details,    details,    sizeof(newNode->details) - 1);
    newNode->actionType[sizeof(newNode->actionType) - 1] = '\0';
    newNode->details   [sizeof(newNode->details)    - 1] = '\0';

    newNode->next = actionStack;  /* new node points to old top */
    actionStack   = newNode;      /* new node becomes the new top */
}

/* View top 5 recent actions (does not remove them) */
void viewRecentActions() {
    if (actionStack == NULL) {
        printf("\n  [INFO] No recent actions recorded yet.\n");
        return;
    }

    printf("\n  ===== RECENT ADMIN ACTIONS (Latest First) =====\n");
    printSingleLine();

    SNode *temp = actionStack;
    int count = 1;

    while (temp != NULL && count <= 5) {
        printf("  [%d] %-22s | %s\n", count, temp->actionType, temp->details);
        temp = temp->next;
        count++;
    }
    printSingleLine();
}

/* ================================================================
   SECTION 6 — LINKED LIST OPERATIONS (Customer Management)
   Linked List = chain of customer cards, each pointing to the next.
   ================================================================ */

/* --- 1. Add a new customer --- */
void addCustomer() {
    /* Allocate memory for the new customer node */
    Customer *newC = (Customer *)malloc(sizeof(Customer));
    if (newC == NULL) {
        printf("  [ERROR] Memory allocation failed!\n");
        return;
    }

    newC->id   = nextCustId++;
    newC->next = NULL;

    printf("\n  ===== ADD NEW CUSTOMER =====\n");
    printf("  Auto-assigned Customer ID: %d\n\n", newC->id);

    printf("  Full Name    : ");
    scanf(" %[^\n]", newC->name);

    printf("  Phone Number : ");
    scanf(" %[^\n]", newC->phone);

    printf("  Address      : ");
    scanf(" %[^\n]", newC->address);

    /* --- Append to the END of the linked list --- */
    if (custHead == NULL) {
        custHead = newC;                /* first customer ever */
    } else {
        Customer *temp = custHead;
        while (temp->next != NULL) {
            temp = temp->next;          /* walk to the last node */
        }
        temp->next = newC;              /* link new node at the end */
    }

    printf("\n  [SUCCESS] Customer '%s' added with ID: %d\n",
           newC->name, newC->id);
}

/* --- 2. Delete a customer by ID --- */
void deleteCustomer() {
    if (custHead == NULL) {
        printf("\n  [INFO] No customers in the system.\n");
        return;
    }

    int id;
    printf("\n  Enter Customer ID to delete: ");
    scanf("%d", &id);

    Customer *curr = custHead;
    Customer *prev = NULL;

    /* Walk the list to find the customer */
    while (curr != NULL && curr->id != id) {
        prev = curr;
        curr = curr->next;
    }

    if (curr == NULL) {
        printf("\n  [ERROR] Customer ID %d not found.\n", id);
        return;
    }

    /* Build the action log string BEFORE freeing memory */
    char logMsg[MAX_TEXT];
    snprintf(logMsg, sizeof(logMsg),
             "Deleted customer #%d (%s)", curr->id, curr->name);

    /* Unlink the node from the chain */
    if (prev == NULL) {
        custHead = curr->next;    /* removing the very first node */
    } else {
        prev->next = curr->next;  /* skip over the deleted node */
    }

    printf("\n  [SUCCESS] Customer '%s' (ID: %d) deleted.\n",
           curr->name, curr->id);

    free(curr);   /* release the memory */

    /* Push to stack so admin can see this was done */
    stackPush("DELETED_CUSTOMER", logMsg);
}

/* --- 3. Search customer by ID or Name --- */
void searchCustomer() {
    if (custHead == NULL) {
        printf("\n  [INFO] No customers in the system.\n");
        return;
    }

    printf("\n  Search by:\n");
    printf("  [1] Customer ID\n");
    printf("  [2] Customer Name\n");
    printf("  Choice: ");
    int choice;
    scanf("%d", &choice);

    Customer *temp  = custHead;
    int       found = 0;

    if (choice == 1) {
        int id;
        printf("  Enter ID: ");
        scanf("%d", &id);

        while (temp != NULL) {
            if (temp->id == id) {
                printf("\n  [FOUND]\n");
                printCustomerDetails(temp);
                found = 1;
                break;
            }
            temp = temp->next;
        }

    } else if (choice == 2) {
        char keyword[MAX_NAME];
        printf("  Enter Name (partial OK): ");
        scanf(" %[^\n]", keyword);

        while (temp != NULL) {
            /* strstr() checks if keyword appears anywhere in the name */
            if (strstr(temp->name, keyword) != NULL) {
                printf("\n  [FOUND]\n");
                printCustomerDetails(temp);
                found = 1;
            }
            temp = temp->next;
        }

    } else {
        printf("\n  [ERROR] Invalid search option.\n");
        return;
    }

    if (!found) {
        printf("\n  [INFO] No matching customer found.\n");
    }
}

/* --- 4. Display all customers --- */
void displayAllCustomers() {
    if (custHead == NULL) {
        printf("\n  [INFO] No customers registered yet.\n");
        return;
    }

    printf("\n  ===== ALL REGISTERED CUSTOMERS =====\n");
    Customer *temp  = custHead;
    int       count = 1;

    while (temp != NULL) {
        printf("\n  Record #%d\n", count++);
        printCustomerDetails(temp);
        temp = temp->next;
    }
}

/* ================================================================
   SECTION 7 — COMPLAINT / REVIEW OPERATIONS
   Admin adds complaints on behalf of customers.
   Stored as a simple linked list; each node has a status field.
   ================================================================ */

/* --- 5. Add a new complaint/review --- */
void addComplaint() {
    Complaint *newComp = (Complaint *)malloc(sizeof(Complaint));
    if (newComp == NULL) {
        printf("  [ERROR] Memory allocation failed!\n");
        return;
    }
    newComp->complaintId = nextCompId++;
    newComp->next        = NULL;
    strcpy(newComp->status, "Pending");

    printf("\n  ===== ADD COMPLAINT / REVIEW =====\n");
    printf("  Complaint ID (auto): %d\n\n", newComp->complaintId);

    printf("  Customer ID          : ");
    scanf("%d", &newComp->customerId);

    printf("  Customer Name        : ");
    scanf(" %[^\n]", newComp->customerName);

    printf("  Complaint Description: ");
    scanf(" %[^\n]", newComp->description);

    /* Append to complaint list */
    if (compHead == NULL) {
        compHead = newComp;
    } else {
        Complaint *temp = compHead;
        while (temp->next != NULL) temp = temp->next;
        temp->next = newComp;
    }

    printf("\n  [SUCCESS] Complaint #%d recorded. Status: Pending\n",
           newComp->complaintId);
    printf("  [TIP] Use Option 7 to add this customer to the service queue.\n");
}

/* --- 6. View all complaints / reviews --- */
void viewAllComplaints() {
    if (compHead == NULL) {
        printf("\n  [INFO] No complaints/reviews on record.\n");
        return;
    }

    printf("\n  ===== ALL COMPLAINTS & REVIEWS =====\n\n");
    Complaint *temp  = compHead;
    int        count = 1;

    while (temp != NULL) {
        printf("  Entry #%d\n", count++);
        printComplaintDetails(temp);
        temp = temp->next;
    }
}

/* ================================================================
   SECTION 8 — QUEUE OPERATIONS (Service Request Management)
   Queue = waiting line. First complaint in = first to be served.
   FIFO: Front is served, new arrivals join at the Rear.
   ================================================================ */

/* --- 7. Add customer to service queue (enqueue) --- */
void enqueue() {
    QNode *newNode = (QNode *)malloc(sizeof(QNode));
    if (newNode == NULL) {
        printf("  [ERROR] Memory allocation failed!\n");
        return;
    }
    newNode->next = NULL;

    printf("\n  ===== ADD TO SERVICE QUEUE =====\n");
    printf("  Customer ID   : ");
    scanf("%d",          &newNode->customerId);
    printf("  Customer Name : ");
    scanf(" %[^\n]",     newNode->customerName);
    printf("  Describe Issue: ");
    scanf(" %[^\n]",     newNode->issue);

    /* Attach to the REAR of the queue */
    if (serviceQueue.rear == NULL) {
        serviceQueue.front = newNode;
        serviceQueue.rear  = newNode;
    } else {
        serviceQueue.rear->next = newNode;
        serviceQueue.rear       = newNode;
    }
    serviceQueue.count++;

    printf("\n  [SUCCESS] Customer added to service queue.\n");
    printf("  Current queue size: %d\n", serviceQueue.count);
}

/* --- 8. Process and resolve the next complaint (dequeue) --- */
void dequeue() {
    if (serviceQueue.front == NULL) {
        printf("\n  [INFO] Service queue is empty. No requests pending.\n");
        return;
    }

    QNode *toResolve   = serviceQueue.front;
    serviceQueue.front = serviceQueue.front->next;

    if (serviceQueue.front == NULL) {
        serviceQueue.rear = NULL;   /* queue is now empty */
    }
    serviceQueue.count--;

    printf("\n  ===== RESOLVING SERVICE REQUEST =====\n");
    printSingleLine();
    printf("  Customer ID   : %d\n",   toResolve->customerId);
    printf("  Customer Name : %s\n",   toResolve->customerName);
    printf("  Issue         : %s\n",   toResolve->issue);
    printSingleLine();
    printf("  [RESOLVED] Request handled. Customer removed from queue.\n");

    /* Log this resolution to the stack */
    char logMsg[MAX_TEXT];
    snprintf(logMsg, sizeof(logMsg),
             "Resolved complaint for #%d (%s)",
             toResolve->customerId, toResolve->customerName);
    stackPush("RESOLVED_COMPLAINT", logMsg);

    /* Also mark the matching complaint in the list as Resolved */
    Complaint *comp = compHead;
    while (comp != NULL) {
        if (comp->customerId == toResolve->customerId &&
            strcmp(comp->status, "Pending") == 0) {
            strcpy(comp->status, "Resolved");
            printf("  [INFO] Complaint #%d marked as Resolved.\n",
                   comp->complaintId);
            break;
        }
        comp = comp->next;
    }

    free(toResolve);
}

/* --- 9. Display the current service queue --- */
void displayQueue() {
    if (serviceQueue.front == NULL) {
        printf("\n  [INFO] Service queue is currently empty.\n");
        return;
    }

    printf("\n  ===== CURRENT SERVICE QUEUE (%d waiting) =====\n",
           serviceQueue.count);

    QNode *temp     = serviceQueue.front;
    int    position = 1;

    while (temp != NULL) {
        printSingleLine();
        printf("  Position : #%d\n",  position++);
        printf("  Cust. ID : %d\n",   temp->customerId);
        printf("  Name     : %s\n",   temp->customerName);
        printf("  Issue    : %s\n",   temp->issue);
        temp = temp->next;
    }
    printSingleLine();
    printf("  Front = Position #1 (next to be served)\n");
}

/* ================================================================
   SECTION 9 — MAIN MENU (Admin Interface)
   ================================================================ */

int main() {
    int choice;

    do {
        printHeader();
        printf("\n  ADMIN MAIN MENU\n");
        printSingleLine();
        printf("  --- CUSTOMER MANAGEMENT ---\n");
        printf("  [1]  Add New Customer\n");
        printf("  [2]  Delete Customer\n");
        printf("  [3]  Search Customer\n");
        printf("  [4]  Display All Customers\n");
        printSingleLine();
        printf("  --- COMPLAINTS & REVIEWS ---\n");
        printf("  [5]  Add Complaint / Review\n");
        printf("  [6]  View All Complaints / Reviews\n");
        printSingleLine();
        printf("  --- SERVICE QUEUE ---\n");
        printf("  [7]  Add Customer to Service Queue\n");
        printf("  [8]  Process Next Service Request (Resolve)\n");
        printf("  [9]  Display Current Service Queue\n");
        printSingleLine();
        printf("  --- RECENT ACTIONS (STACK) ---\n");
        printf("  [10] View Recent Admin Actions\n");
        printSingleLine();
        printf("  [0]  Exit System\n");
        printDoubleLine();
        printf("  Admin Choice: ");
        scanf("%d", &choice);
        printf("\n");

        switch (choice) {
            case 1:  addCustomer();       break;
            case 2:  deleteCustomer();    break;
            case 3:  searchCustomer();    break;
            case 4:  displayAllCustomers();break;
            case 5:  addComplaint();      break;
            case 6:  viewAllComplaints(); break;
            case 7:  enqueue();           break;
            case 8:  dequeue();           break;
            case 9:  displayQueue();      break;
            case 10: viewRecentActions(); break;
            case 0:
                printDoubleLine();
                printf("  System closed. Goodbye, Admin.\n");
                printDoubleLine();
                break;
            default:
                printf("  [ERROR] Invalid option. Please choose 0-10.\n");
        }

        if (choice != 0) {
            pauseScreen();
        }

    } while (choice != 0);

    return 0;
}
