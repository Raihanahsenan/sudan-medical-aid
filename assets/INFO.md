Tab 1

2.0 User Requirements and Business Rules

**2.1)** **Patient & Case Management**

Table 1: User Requirements and Business Rules for Patient and their cases  

| **User Requirement** | **Business Rule** |
| --- | --- |
| 2.1.1) The patient should be able to register their personal details in the system, including name, gender, and others. This ensures that the system recognizes them as an individual who can submit medical cases. | 2.1.1) The relationship between Patient and Medical Case is one‑to‑many: one patient can submit multiple cases, but each case must belong to exactly one patient. |
| --- | --- |
| 2.1.2) After the patient enters their personal information, they must be able to create a new medical case by entering the health situation and financial need. At the moment of submission, the system automatically sets the case status to Pending. | 2.1.2) The relationship between Medical Case and Case History ensures that every case starts with a default status of Pending and only administrators can later update this status, and each change is logged for accountability. |
| --- | --- |
| 2.1.3) During submission, the patient uploads supporting medical documents such as prescriptions, test results, or scans. These files are attached to the case at the time of submission and cannot be added or modified afterward. | 2.1.3) The relationship between Medical Case and Medical File is one‑to‑many: each case can have multiple files, but each file belongs to exactly one case. Files are locked after submission. |
| --- | --- |
| 2.1.4) The patient must specify whether the case is a Treatment Case or a Medication Case, If it is treatment, they provide general information about the care needed. If it is medication, they provide general information about the medicine required. | 2.1.4) The relationship between Medical Case and its subtypes (Treatment Case and Medication Case) is one‑to‑one, a medical case must be one of the two. Each medical case must belong to exactly one subtype, determined by the CASE_TYPE discriminator. |
| --- | --- |
| 2.1.5) After submission, the patient waits while administrators review and verify the case. The patient cannot change any details once submitted, but they can view the case status updates. | 2.1.5) The relationship between Medical Case and Case History is one‑to‑many: each case can have multiple history records, but each history record belongs to exactly one case. Only administrators can create history entries. |
| --- | --- |

**Key Constraints:**

- The primary key of the PATIENT entity is PATIENT_ID.
- The MEDICAL_CASE entity has CASE_ID as its primary key. It also includes foreign keys: PATIENT_ID from the PATIENT entity and USER_ID from the USER entity.
- The MEDICAL_FILE entity has FILE_ID as its primary key and includes a foreign key CASE_ID from the MEDICAL_CASE entity.
- The MED_CASE_HISTORY entity has HISTORY_ID as its primary key and includes a foreign key CASE_ID from the MEDICAL_CASE entity.
- The TREATMENT_CASE entity has CASE_ID as both its primary key and foreign key inherited from the MEDICAL_CASE entity.
- The MEDICATION_CASE entity has CASE_ID as both its primary key and foreign key inherited from the MEDICAL_CASE entity.

**Relationships:**

- The PATIENT entity and MEDICAL_CASE entity have a one-to-many, strong (non-identifying) relationship (refer to business rule 2.1.1). Every medical case must be associated with a patient (mandatory), and a patient can't exist without any medical cases (mandatory), though it is enforced later both are created together.  

- The MEDICAL_CASE entity and MEDICAL_FILE entity have a one-to-many relationship (refer to business rule 2.1.3). This is a strong (non-identifying) relationship because MEDICAL_FILE has its own primary key and references MEDICAL_CASE via a foreign key. A medical case may exist without any files (optional), while every medical file must belong to a case (mandatory).  

- The MEDICAL_CASE entity and MED_CASE_HISTORY entity have a one-to-many relationship (refer to business rule 2.1.5). This is a strong (non-identifying) relationship because MED_CASE_HISTORY has its own primary key and references MEDICAL_CASE via a foreign key. A medical case may exist without any history records (optional), while every history record must belong to a medical case (mandatory).  

- The MEDICAL_CASE entity and TREATMENT entity have a one-to-one supertype/subtype relationship (refer to business rule 2.1.4). This is an identifying (weak) relationship because the primary key of TREATMENT is inherited from MEDICAL_CASE. MEDICAL_CASE is mandatory to TREATMENT, while TREATMENT is disjoint and mandatory depending on the case type, it's existence depends on supertype.  

- The MEDICAL_CASE entity and MEDICATION entity have a one-to-one supertype/subtype relationship (refer to business rule 2.1.4). This is an identifying (weak) relationship because the primary key of MEDICATION is inherited from MEDICAL_CASE. MEDICAL_CASE is mandatory to MEDICATION, while MEDICATION is disjoint and mandatory depending on the case type, it's existence depends on supertype.  

**2.5) Cross Module**

Table 1: User Requirements and Business Rules for Module 1

| **User Requirement** | **Business Rule** |
| --- | --- |
| 2.5.1) A patient must log in before submitting a medical case. Logging in ensures that the patient's identity is recognized and that they can later return to track their case. | 2.5.1) The relationship between Medical Case and User is one-to-many: each logged‑in user can submit multiple medical cases, but each case is tied to exactly one user account. |
| --- | --- |
| 2.5.2) A donor may choose to directly support a patient's medical case. When this happens, the donation is linked to that specific case. | 2.5.2) The relationship between Medical Case and donor is many to many: A donor can contribute to multiple medical cases, and each case can receive donations from multiple donors. |
| --- | --- |
| 2.5.3) A medical provider can contribute by donating services or medication to a patient's case. The assignment of a provider to a case can be tracked. | 2.5.3) The relationship between Medical Case and Medical Provider is many to many: a provider can be linked to multiple medical cases, and each case can involve multiple providers. |
| --- | --- |

**Key Constraints:**

- The primary key of the USER entity is USER_ID.
- The CASE_DONATION entity has a composite primary key consisting of CASE_ID from MEDICAL_CASE and DONOR_ID from DONOR.
- The PROVIDER_CASE_ASSIGNMENT entity has a composite primary key consisting of CASE_ID and PROVIDER_ID. It includes foreign keys from the MEDICAL_CASE and MEDICAL_PROVIDER entities.

**Relationships:**

- The USER entity and MEDICAL_CASE entity have a one-to-many relationship (refer to business rule 2.5.1). This is a strong (non-identifying) relationship because MEDICAL_CASE has its own primary key and references USER via a foreign key. Each medical case must be associated with a user (mandatory), while a user may exist without creating any cases (optional).  

- The MEDICAL_CASE entity and CASE_DONATION entity have a one-to-many relationship (refer to business rule 2.5.2). This is a strong (non-identifying) relationship because CASE_DONATION has its own composite primary key consisting of CASE_ID and DONOR_ID, which also serve as foreign keys referencing MEDICAL_CASE and DONOR, respectively. Each donation must be associated with a medical case and a donor (mandatory), while a medical case and a donor may exist without any donations (optional).  

- The MEDICAL_CASE entity and PROVIDER_CASE_ASSIGNMENT entity have a one-to-many relationship (refer to business rule 2.5.3). This is a strong (non-identifying) relationship because PROVIDER_CASE_ASSIGNMENT has its own composite primary key consisting of CASE_ID and PROVIDER_ID, which also serve as foreign keys referencing MEDICAL_CASE and MEDICAL_PROVIDER, respectively. Each provider assignment must be associated with a medical case and a provider (mandatory), while a medical case and a provider may exist without any assignments (optional).

### **Clarification:**

- In PATIENT entity, PATIENT_ID is the primary key which uniquely identifies each patient in the system. Other attributes include PATIENT_NAME, PATIENT_AGE, PATIENT_GENDER, PATIENT_CONTACT, and PATIENT_ADDRESS, representing the patient's personal information. A patient can have one or more medical cases, but a medical case cannot exist without a patient.
- In MEDICAL_CASE entity, CASE_ID is the primary key which uniquely identifies each medical case. Foreign keys include USER_ID referencing the user who submitted the case, and PATIENT_ID referencing the associated patient. Other attributes include CASE_TITLE, CASE_DESCRIPTION, CASE_REQ_AMOUNT(requested amount), CASE_COLL_AMOUNT(collected amount), CASE_STATUS( pending, rejected or approved), CASE_URGENCY(level of urgency e.g. low or urgent), CASE_CREATED_AT(timestamp), and CASE_TYPE(treatment or medication). Each medical case must be associated with a patient and a user.
- In TREATMENT subtype, CASE_ID is both the primary key and foreign key referencing MEDICAL_CASE. It stores treatment-specific information for cases classified as treatments including,TREATMENT_TYPE( like surgery, dialysis), SPECIALTY (like General Surgery, Pediatrics, Dermatology) , REQUIRES_HOSPITALIZATION(yes or no) , ESTIMATED_DURATION (if yes, how long). The relationship with MEDICAL_CASE is non-identifying, complete, and disjoint, meaning every medical case must belong to either TREATMENT or MEDICATION, but a case cannot belong to both.
- In MEDICATION subtype, CASE_ID is both the primary key and foreign key referencing MEDICAL_CASE. It stores medication-specific information for cases classified as medications including MEDICATION_NAME, DOSAGE, DURATION, HAS_PRESCRIPTION. The relationship with MEDICAL_CASE is non-identifying, complete, and disjoint, as described for the TREATMENT subtype.
- In MEDICAL_FILE entity, FILE_ID is the primary key which uniquely identifies each file. CASE_ID is a foreign key referencing MEDICAL_CASE. Other attributes include FILE_NAME, FILE_PATH, and FILE_TYPE (image or video). A medical case may have zero or many files, but each file must be associated with a medical case.
- In MED_CASE_HISTORY entity, HISTORY_ID is the primary key which uniquely identifies each history record. CASE_ID is a foreign key referencing MEDICAL_CASE, Other attributes include FIELD_UPDATED( auto CASE_STATUS), OLD_VALUE (before updating), NEW_VALUE (after updating), HIS_UPDATED_BY(the admin who updated it) and HIS_UPDATED_AT(timestamp). A medical case may exist without history records, but each history record must be associated with a case.

## **Explanation**

1- The PATIENT entity represents individuals who require medical assistance within the donation platform. It acts as the central point for linking medical cases to real-world patients. A patient may have multiple medical cases, and the entity stores all essential personal information required to identify and contact them.

2- The MEDICAL_CASE entity represents each case submitted to the platform for support or treatment. It captures all key information about the case, including the type, explanation about the case, requested and collected amounts, and the patient who submitted it. This entity is the core of the system, serving as the supertype for specialized subtypes such as TREATMENT and MEDICATION, and connects patients to donations, providers, and files.

3- The TREATMENT subtype stores information specific to medical cases that require treatment procedures. It allows the system to differentiate cases that are treatment-based from other case types. It is linked to the MEDICAL_CASE supertype and ensures that every treatment case is classified and categorized properly for further processing or reporting.

4- The MEDICATION subtype stores information specific to cases that involve medications. Like TREATMENT, it differentiates medical cases based on their type and ensures that all relevant medication details are tracked. Both subtypes help maintain a structured classification of cases for management and reporting.

5- The MEDICAL_FILE entity stores digital files related to medical cases, such as images, videos, or documents. It allows cases to be accompanied by supporting evidence or medical records, which can be reviewed by providers, administrators, or donors. A case can have multiple files, but each file must be linked to a case.

6- The MED_CASE_HISTORY entity tracks all changes made to medical cases for auditing and transparency purposes. It records what field was updated, the old status and new status, the timestamp, and who made the change. This ensures accountability and provides a complete history of each case, helping administrators monitor updates and maintain data integrity.

**Cross Module**

7- The USER entity represents individuals who register and log in to the platform. A user may submit medical cases, make donations, or perform both roles. The users can track all cases submitted and donations made by them. A user may exist without submitting any medical cases, as some users may act only as donors. Therefore, the relationship between USER and MEDICAL_CASE is optional on the user side but mandatory on the medical case side while every medical case and donation must be associated with a logged-in user.

8- The PROVIDER_CASE_ASSIGNMENT entity tracks the assignment of healthcare providers to medical cases. It allows the system to manage which donation by the provider, which could be medication, service like surgery or discount, should be linked to specific cases, along with assignment status could be in transit, pending, or completed, and timestamps. This entity supports case management and accountability within the platform.

9- The CASE_DONATION entity represents donations made by donors towards medical cases. It links donors to the cases they contribute to. This entity is essential for tracking financial support for cases and ensuring transparency in funding.

**Comment:**

The **USER** entity is a shared core entity and does not belong to any specific module. It is required to support authentication, authorization, and activity tracking across the entire system. The USER entity enables users to log in and interact with different modules, such as submitting medical cases and making donations, without being tied to a single functional module.

Tab 17

## **1️⃣ Functional Requirements (FR)**

### **1.1 User Management**

- The system shall allow users to sign up using full name, email, and password.  

- The system shall allow registered users to log in and log out.  

- The system shall allow logged in users to act either as patients or donors or both.  

- The system shall prevent duplicate user registration using the same email address.  

- The system shall maintain a user session after successful login.  

- The system shall implement automatic session timeout after 30 minutes of inactivity.

### **1.2 Medical Case Management**

- The system shall allow a logged-in user(patient) to submit a medical case form.  

- The system shall require all mandatory case and patient fields to be filled before submission.  

- The system shall allow them to edit or delete a form.  

- The system shall automatically assign a **default case status of pending** upon submission.  

- The system shall ensure the requested amount is **not less than 50,000 SDG**.  

- The system shall allow users to upload medical files (images or videos) related to a case.  

- The system shall allow users to view their submitted cases and their current status.  

- The system shall display cases publicly **only after admin approval**.  

- The system shall allow the patient to update or delete a form after submission.  

- Based on the selected case type (Treatment/Medication), the patient must provide general information about the required care or medicine.  

- The system shall allow users to search medical cases using keywords.  

- The system shall allow filtering by:  
  - Case urgency  

  - Case type (treatment or medication)  

  - Medical specialty  

- The system shall allow sorting results from **oldest to newest** and **newest to oldest**.  

- The system shall display the **total number of cases** after filtering.  

- The system shall automatically send an email notification when a medical case is submitted.  

- Users shall be able to click and view to see full case details.  

- The system shall notify users via email when the case status changes.  

- The system shall allow donations to a case through the donor interface.  

- The system shall allow the patient to upload up to only 4 files with maximum 10 MB.  

- The system shall automatically record changes to case status and urgency.  

- The system shall store the previous and new values of updated fields.  

- The system shall record the admin who performed the update.  

- The system shall store the date and time of each update.  

### **1.4 Admin Management**

- The system shall allow admins to approve or reject cases.  

- The system shall allow admins to update case status (approved, completed).  

- The system shall allow admins to log in.  

- The system shall allow admins to assign medical providers to cases.  

- The system shall record the admin identifier for all admin actions.  

- The system shall allow admins to create events for campaigns.  

- The system shall allow the admins to display notes or updates on the patient's progress if it is meant for the public.  

- The system shall allow the admin to see reports or filter: total donors, funded cases, urgent cases, treatment by specialty, donation analysis.

### **1.5 Medical Provider Management**

- The system shall store medical provider details including license and contact information after submitting a form.  

- The system shall allow them to edit or delete a form.  

- The system shall track the assignment status of providers to cases.  

- The system shall allow providers to donate services to cases.  

- The system shall notify providers when they are assigned to a case or rejected.  

- The system shall automatically update the case's "Remaining Amount Needed" when services are assigned.  

- The system shall display featured providers and their contribution if it is set for public.

### **1.6 Donation Management**

- The system shall allow donors to make donations.  

- The system shall support donations of type case, campaign, or general.  

- The system shall automatically determine the donation type based on the donation source.  

- The system shall validate that the donation amount is positive (greater than zero) and does not exceed the remaining amount needed for the case/campaign.  

- During the donation process, the donor shall have the option to remain anonymous.
  - If "Anonymous" is selected, the donor's name must be masked in any public donation list.  

- The system shall generate and email a detailed donation receipt containing: donation ID, date, amount, and beneficiary details.  

- A donor shall be able to view a history of their past transactions  

- The system shall link each donation to its donor and payment method can be via credit/debit card or visa.

**Campaign & Organization  
**

- The system shall allow a registered active organization to create a new campaign via the form.  

- The system shall allow them to edit or delete a form.  

- The system shall validate that the organization exists in the database before allowing campaign creation.  

- The system shall allow sorting results from **oldest to newest** and **newest to oldest**.  

- The system shall display detailed information for a campaign when a user clicks "View More"  

- Users shall be able to click and view to see full event details.  

- Users shall be able to click and view to see full campaign details.  

- The system shall allow donations to a campaign through the donor interface.  

- The system shall update the total raised amount for the campaign automatically after a donation.  

- The system shall allow only one file per campaign or event.  

- The system shall send emails to organizations when: 50%, 75%, 90%, and 100% of target is reached.

## **2️⃣ Non-Functional Requirements (NFR)**

### **2.1 Security**

- The system shall hash all user passwords before storing them in the database.  

- The system shall restrict access to admin features to authorized admins only.  

- The system shall validate all uploaded files to prevent malicious content.  

- The system shall prevent unauthorized access using session-based authentication.  

- Failed login attempts shall be limited to 5 attempts within 15 minutes  

### **2.2 Performance**

- The system shall handle concurrent users without data inconsistency.  

- The system shall return filtered case results within an acceptable response time.  

- The system shall efficiently manage large numbers of uploaded medical files.  

### **2.3 Reliability**

- The system shall ensure data integrity using database constraints and transactions.  

- The system shall roll back database changes if an error occurs during case creation.  

- The system shall ensure uploaded files are not saved unless database insertion succeeds.  

### **2.4 Usability**

- The system shall provide clear validation messages for incorrect or missing input.  

- The system shall display user-friendly error messages.  

- The system shall provide a simple and intuitive user interface.  

### **2.5 Maintainability**

- The system shall follow a modular backend structure (separate files for cases, donations, users).  

- The system shall allow future integration of SMS notifications without major system redesign.  

- The system shall use standard technologies (PHP, MySQL, PDO).  

### **2.6 Compatibility**

- The system shall run on XAMPP using Apache, PHP, and MySQL.  

- The system shall be compatible with modern web browsers.

Tab 2

**Relationships:**

- The PATIENT entity and MEDICAL_CASE entity have a one-to-many, strong (non-identifying) relationship (refer to business rule 2.1.1). Every medical case must be associated with a patient (mandatory), and a patient can't exist without any medical cases (mandatory), though it is enforced later both are created together.  

- The MEDICAL_CASE entity and MEDICAL_FILE entity have a one-to-many relationship (refer to business rule 2.1.3). This is a strong (non-identifying) relationship because MEDICAL_FILE has its own primary key and references MEDICAL_CASE via a foreign key. A medical case may exist without any files (optional), while every medical file must belong to a case (mandatory).  

- The MEDICAL_CASE entity and MED_CASE_HISTORY entity have a one-to-many relationship (refer to business rule 2.1.5). This is a strong (non-identifying) relationship because MED_CASE_HISTORY has its own primary key and references MEDICAL_CASE via a foreign key. A medical case may exist without any history records (optional), while every history record must belong to a medical case (mandatory).  

- The MEDICAL_CASE entity and TREATMENT entity have a one-to-one supertype/subtype relationship (refer to business rule 2.1.4). This is an identifying (weak) relationship because the primary key of TREATMENT is inherited from MEDICAL_CASE. MEDICAL_CASE is mandatory to TREATMENT, while TREATMENT is disjoint and mandatory depending on the case type, it's existence depends on supertype.  

- The MEDICAL_CASE entity and MEDICATION entity have a one-to-one supertype/subtype relationship (refer to business rule 2.1.4). This is an identifying (weak) relationship because the primary key of MEDICATION is inherited from MEDICAL_CASE. MEDICAL_CASE is mandatory to MEDICATION, while MEDICATION is disjoint and mandatory depending on the case type, it's existence depends on supertype.

**Key Constraints:**

- The primary key of the PATIENT entity is PATIENT_ID.
- The MEDICAL_CASE entity has CASE_ID as its primary key. It also includes foreign keys: PATIENT_ID from the PATIENT entity and USER_ID from the USER entity.
- The MEDICAL_FILE entity has FILE_ID as its primary key and includes a foreign key CASE_ID from the MEDICAL_CASE entity.
- The MED_CASE_HISTORY entity has HISTORY_ID as its primary key and includes a foreign key CASE_ID from the MEDICAL_CASE entity.
- The TREATMENT_CASE entity has CASE_ID as both its primary key and foreign key inherited from the MEDICAL_CASE entity.
- The MEDICATION_CASE entity has CASE_ID as both its primary key and foreign key inherited from the MEDICAL_CASE entity.

## **Explanation**

- The PATIENT entity represents individuals who require medical assistance within the donation platform. It acts as the central point for linking medical cases to real-world patients. A patient may have multiple medical cases, and the entity stores all essential personal information required to identify and contact them.
- The MEDICAL_CASE entity represents each case submitted to the platform for support or treatment. It captures all key information about the case, including the type, explanation about the case, requested and collected amounts, and the patient who submitted it. This entity is the core of the system, serving as the supertype for specialized subtypes such as TREATMENT and MEDICATION, and connects patients to donations, providers, and files.
- The TREATMENT subtype stores information specific to medical cases that require treatment procedures. It allows the system to differentiate cases that are treatment-based from other case types. It is linked to the MEDICAL_CASE supertype and ensures that every treatment case is classified and categorized properly for further processing or reporting.
- The MEDICATION subtype stores information specific to cases that involve medications. Like TREATMENT, it differentiates medical cases based on their type and ensures that all relevant medication details are tracked. Both subtypes help maintain a structured classification of cases for management and reporting.
- The MEDICAL_FILE entity stores digital files related to medical cases, such as images, videos, or documents. It allows cases to be accompanied by supporting evidence or medical records, which can be reviewed by providers, administrators, or donors. A case can have multiple files, but each file must be linked to a case.
- The MED_CASE_HISTORY entity tracks all changes made to medical cases for auditing and transparency purposes. It records what field was updated, the old status and new status, the timestamp, and who made the change. This ensures accountability and provides a complete history of each case, helping administrators monitor updates and maintain data integrity.

### **Clarification:**

- In PATIENT entity, PATIENT_ID is the primary key which uniquely identifies each patient in the system. Other attributes include PATIENT_NAME, PATIENT_AGE, PATIENT_GENDER, PATIENT_CONTACT, and PATIENT_ADDRESS, representing the patient's personal information. A patient can have one or more medical cases, but a medical case cannot exist without a patient.
- In MEDICAL_CASE entity, CASE_ID is the primary key which uniquely identifies each medical case. Foreign keys include USER_ID referencing the user who submitted the case, and PATIENT_ID referencing the associated patient. Other attributes include CASE_TITLE, CASE_DESCRIPTION, CASE_REQ_AMOUNT(requested amount), CASE_COLL_AMOUNT(collected amount), CASE_STATUS( pending, rejected or approved), CASE_URGENCY(level of urgency e.g. low or urgent), CASE_CREATED_AT(timestamp), and CASE_TYPE(treatment or medication). Each medical case must be associated with a patient and a user.
- In TREATMENT subtype, CASE_ID is both the primary key and foreign key referencing MEDICAL_CASE. It stores treatment-specific information for cases classified as treatments including,TREATMENT_TYPE( like surgery, dialysis), SPECIALTY (like General Surgery, Pediatrics, Dermatology) , REQUIRES_HOSPITALIZATION(yes or no) , ESTIMATED_DURATION (if yes, how long). The relationship with MEDICAL_CASE is non-identifying, complete, and disjoint, meaning every medical case must belong to either TREATMENT or MEDICATION, but a case cannot belong to both.
- In MEDICATION subtype, CASE_ID is both the primary key and foreign key referencing MEDICAL_CASE. It stores medication-specific information for cases classified as medications including MEDICATION_NAME, DOSAGE, DURATION, HAS_PRESCRIPTION. The relationship with MEDICAL_CASE is non-identifying, complete, and disjoint, as described for the TREATMENT subtype.
- In MEDICAL_FILE entity, FILE_ID is the primary key which uniquely identifies each file. CASE_ID is a foreign key referencing MEDICAL_CASE. Other attributes include FILE_NAME, FILE_PATH, and FILE_TYPE (image or video). A medical case may have zero or many files, but each file must be associated with a medical case.
- In MED_CASE_HISTORY entity, HISTORY_ID is the primary key which uniquely identifies each history record. CASE_ID is a foreign key referencing MEDICAL_CASE, Other attributes include FIELD_UPDATED( auto CASE_STATUS), OLD_VALUE (before updating), NEW_VALUE (after updating), HIS_UPDATED_BY(the admin who updated it) and HIS_UPDATED_AT(timestamp). A medical case may exist without history records, but each history record must be associated with a case.

**2.5) Cross Module**

Table 1: User Requirements and Business Rules for Module 1

| **User Requirement** | **Business Rule** |
| --- | --- |
| 2.5.1) A patient must log in before submitting a medical case. Logging in ensures that the patient's identity is recognized and that they can later return to track their case. | 2.5.1) The relationship between Medical Case and User is one-to-many: each logged‑in user can submit multiple medical cases, but each case is tied to exactly one user account. |
| --- | --- |
| 2.5.2) A donor may choose to directly support a patient's medical case. When this happens, the donation is linked to that specific case. | 2.5.2) The relationship between Medical Case and donor is many to many: A donor can contribute to multiple medical cases, and each case can receive donations from multiple donors. |
| --- | --- |
| 2.5.3) A medical provider can contribute by donating services or medication to a patient's case. The assignment of a provider to a case can be tracked. | 2.5.3) The relationship between Medical Case and Medical Provider is many to many: a provider can be linked to multiple medical cases, and each case can involve multiple providers. |
| --- | --- |

**Key Constraints:**

- The primary key of the USER entity is USER_ID.
- The CASE_DONATION entity has a composite primary key consisting of CASE_ID from MEDICAL_CASE and DONOR_ID from DONOR.
- The PROVIDER_CASE_ASSIGNMENT entity has a composite primary key consisting of CASE_ID and PROVIDER_ID. It includes foreign keys from the MEDICAL_CASE and MEDICAL_PROVIDER entities.

**Relationships:**

- The USER entity and MEDICAL_CASE entity have a one-to-many relationship (refer to business rule 2.5.1). This is a strong (non-identifying) relationship because MEDICAL_CASE has its own primary key and references USER via a foreign key. Each medical case must be associated with a user (mandatory), while a user may exist without creating any cases (optional).  

- The MEDICAL_CASE entity and CASE_DONATION entity have a one-to-many relationship (refer to business rule 2.5.2). This is a strong (non-identifying) relationship because CASE_DONATION has its own composite primary key consisting of CASE_ID and DONOR_ID, which also serve as foreign keys referencing MEDICAL_CASE and DONOR, respectively. Each donation must be associated with a medical case and a donor (mandatory), while a medical case and a donor may exist without any donations (optional).  

- The MEDICAL_CASE entity and PROVIDER_CASE_ASSIGNMENT entity have a one-to-many relationship (refer to business rule 2.5.3). This is a strong (non-identifying) relationship because PROVIDER_CASE_ASSIGNMENT has its own composite primary key consisting of CASE_ID and PROVIDER_ID, which also serve as foreign keys referencing MEDICAL_CASE and MEDICAL_PROVIDER, respectively. Each provider assignment must be associated with a medical case and a provider (mandatory), while a medical case and a provider may exist without any assignments (optional).

**Explanation:  
**

- The USER entity represents individuals who register and log in to the platform. A user may submit medical cases, make donations, or perform both roles. The users can track all cases submitted and donations made by them. A user may exist without submitting any medical cases, as some users may act only as donors. Therefore, the relationship between USER and MEDICAL_CASE is optional on the user side but mandatory on the medical case side while every medical case and donation must be associated with a logged-in user.
- The PROVIDER_CASE_ASSIGNMENT entity tracks the assignment of healthcare providers to medical cases. It allows the system to manage which donation by the provider, which could be medication, service like surgery or discount, should be linked to specific cases, along with assignment status could be in transit, pending, or completed, and timestamps. This entity supports case management and accountability within the platform.
- The CASE_DONATION entity represents donations made by donors towards medical cases. It links donors to the cases they contribute to. This entity is essential for tracking financial support for cases and ensuring transparency in funding.

Clarification

**Comment:**

The **USER** entity is a shared core entity and does not belong to any specific module. It is required to support authentication, authorization, and activity tracking across the entire system. The USER entity enables users to log in and interact with different modules, such as submitting medical cases and making donations, without being tied to a single functional module.

### **3.4 Filtering and Search**

- Users can filter medical cases by:  
  - Urgency (low, medium, urgent)  

  - Case type (Treatment / Medication)  

  - Specialty (for Treatment cases)  

- Users can **sort by creation date** (oldest → newest, newest → oldest).  

- Users can **search cases** by title, patient name, or description keywords.  

- System displays **number of matching cases** after filtering.

db.php

<?php

\$host = 'localhost';

\$db = 'SRCS'';  
\$user = 'root';

\$pass = ''; // default for XAMPP

\$charset = 'utf8mb4';

\$dsn = "mysql:host=\$host;dbname=\$db;charset=\$charset";

\$options = \[

PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

\];

try {

\$pdo = new PDO(\$dsn, \$user, \$pass, \$options);

} catch (PDOException \$e) {

exit("Database connection failed: " . \$e->getMessage());

}

user

logn.php

<?php

require 'db.php';

if (\$\_SERVER\['REQUEST_METHOD'\] !== 'POST') exit("Invalid request");

\$email = trim(\$\_POST\['email'\] ?? '');

\$password = trim(\$\_POST\['password'\] ?? '');

if (!\$email || !\$password) exit("Email and password required");

// Get user

\$stmt = \$pdo->prepare("SELECT USER_ID, USER_FULL_NAME, PASSWORD_HASH FROM USER WHERE USER_EMAIL = ?");

\$stmt->execute(\[\$email\]);

\$user = \$stmt->fetch();

if (!\$user || !password_verify(\$password, \$user\['PASSWORD_HASH'\])) {

http_response_code(401);

exit("Invalid credentials");

}

// Authenticated → save in session

\$\_SESSION\['user_id'\] = \$user\['USER_ID'\];

\$\_SESSION\['full_name'\] = \$user\['USER_FULL_NAME'\];

echo "Login successful!";

?>

signup

<?php

require 'db.php';

if (\$\_SERVER\['REQUEST_METHOD'\] !== 'POST') exit("Invalid request");

\$fullName = trim(\$\_POST\['full_name'\] ?? '');

\$email = trim(\$\_POST\['email'\] ?? '');

\$password = trim(\$\_POST\['password'\] ?? '');

if (!\$fullName || !\$email || !\$password) {

http_response_code(400);

exit("All fields are required");

}

// Check if email exists

\$stmt = \$pdo->prepare("SELECT USER_ID FROM USER WHERE USER_EMAIL = ?");

\$stmt->execute(\[\$email\]);

if (\$stmt->rowCount() > 0) exit("Email already registered");

// Hash password

\$hash = password_hash(\$password, PASSWORD_BCRYPT);

// Insert user

\$stmt = \$pdo->prepare("INSERT INTO USER (USER_FULL_NAME, USER_EMAIL, PASSWORD_HASH) VALUES (?, ?, ?)");

\$stmt->execute(\[\$fullName, \$email, \$hash\]);

echo "Signup successful!";

?>

logout

<?php

session_start();

session_unset();

session_destroy();

echo "Logged out successfully!";

?>

dashboard_php

\-- 1️⃣ USER

CREATE TABLE USER (

USER_ID INT(7) AUTO_INCREMENT,

USER_FULL_NAME VARCHAR(100) NOT NULL,

USER_EMAIL VARCHAR(100) NOT NULL UNIQUE,

PASSWORD_HASH VARCHAR(255) NOT NULL,

CONSTRAINT PK_USER PRIMARY KEY (USER_ID)

);

### **Queries**

**1️⃣ Get user info for welcome**

SELECT USER_FULL_NAME

FROM USER

WHERE USER_ID = :user_id;

**2️⃣ Total donated, number of donations, life impacted**

SELECT

COALESCE(SUM(d.DONATION_AMOUNT),0) AS total_donated,

COUNT(d.DONATION_ID) AS donation_count,

COUNT(DISTINCT mc.CASE_ID) AS cases_submitted,

COALESCE(SUM(d.DONATION_AMOUNT),0) AS life_impacted

FROM DONOR dr

LEFT JOIN DONATION d ON dr.DONOR_ID = d.DONOR_ID

LEFT JOIN MEDICAL_CASE mc ON dr.USER_ID = mc.PATIENT_ID

WHERE dr.USER_ID = :user_id;

life_impacted is interpreted as the **total amount donated**, same as total_donated.

**3️⃣ My Donations Overview** (for the "My Donations" tab)

SELECT

d.DONATION_AMOUNT,

d.DONATION_DATE,

CASE

WHEN d.DONATION_TYPE = 'case' THEN mc.CASE_TITLE

ELSE c.CAMP_TITLE

END AS donation_title,

d.DONATION_TYPE,

d.CASE_ID,

d.CAMP_ID

FROM DONATION d

JOIN DONOR dr ON d.DONOR_ID = dr.DONOR_ID

LEFT JOIN MEDICAL_CASE mc ON d.DONATION_TYPE = 'case' AND d.CASE_ID = mc.CASE_ID

LEFT JOIN CAMPAIGN c ON d.DONATION_TYPE = 'campaign' AND d.CAMP_ID = c.CAMP_ID

WHERE dr.USER_ID = :user_id

ORDER BY d.DONATION_DATE DESC;

**4️⃣ My Cases Overview** (for the "My Cases" tab)

SELECT

mc.CASE_ID,

mc.CASE_TITLE,

mc.CASE_REQ_AMOUNT AS goal_amount,

mc.CASE_COLL_AMOUNT AS raised_amount,

ROUND((mc.CASE_COLL_AMOUNT / NULLIF(mc.CASE_REQ_AMOUNT,0))\*100,0) AS progress_percentage,

mc.CASE_STATUS,

h.HIS_UPDATED_AT AS approved_date

FROM MEDICAL_CASE mc

LEFT JOIN MED_CASE_HISTORY h

ON mc.CASE_ID = h.CASE_ID AND h.FIELD_UPDATED = 'CASE_STATUS' AND h.NEW_VALUE = 'approved'

WHERE mc.PATIENT_ID = :user_id

ORDER BY mc.CASE_CREATED_AT DESC;

<?php

session_start();

require 'db.php';

if (!isset(\$\_SESSION\['user_id'\])) {

http_response_code(401);

exit(json_encode(\['error' => 'Login required'\]));

}

\$userId = \$\_SESSION\['user_id'\];

try {

// -------------------

// 1️⃣ Welcome

// -------------------

\$stmt = \$pdo->prepare("SELECT USER_FULL_NAME FROM USER WHERE USER_ID = ?");

\$stmt->execute(\[\$userId\]);

\$userName = \$stmt->fetchColumn();

// -------------------

// 2️⃣ Dashboard summary

// -------------------

\$stmt = \$pdo->prepare("

SELECT

COALESCE(SUM(d.DONATION_AMOUNT),0) AS total_donated,

COUNT(d.DONATION_ID) AS donation_count,

COUNT(DISTINCT mc.CASE_ID) AS cases_submitted,

COUNT(DISTINCT CASE WHEN d.DONATION_TYPE='case' THEN d.CASE_ID END) AS life_impacted

FROM DONOR dr

LEFT JOIN DONATION d ON dr.DONOR_ID = d.DONOR_ID

LEFT JOIN PATIENT p ON dr.USER_ID = p.USER_ID

LEFT JOIN MEDICAL_CASE mc ON p.PATIENT_ID = mc.PATIENT_ID

WHERE dr.USER_ID = ?

");

\$stmt->execute(\[\$userId\]);

\$summary = \$stmt->fetch(PDO::FETCH_ASSOC);

// -------------------

// 3️⃣ My donations overview

// -------------------

\$stmt = \$pdo->prepare("

SELECT

d.DONATION_AMOUNT,

d.DONATION_DATE,

CASE

WHEN d.DONATION_TYPE = 'case' THEN mc.CASE_TITLE

ELSE c.CAMP_TITLE

END AS donation_title,

d.DONATION_TYPE,

d.CASE_ID,

d.CAMP_ID

FROM DONATION d

JOIN DONOR dr ON d.DONOR_ID = dr.DONOR_ID

LEFT JOIN MEDICAL_CASE mc ON d.DONATION_TYPE = 'case' AND d.CASE_ID = mc.CASE_ID

LEFT JOIN CAMPAIGN c ON d.DONATION_TYPE = 'campaign' AND d.CAMP_ID = c.CAMP_ID

WHERE dr.USER_ID = ?

ORDER BY d.DONATION_DATE DESC

");

\$stmt->execute(\[\$userId\]);

\$myDonations = \$stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------

// 4️⃣ My cases overview

// -------------------

\$stmt = \$pdo->prepare("

SELECT

mc.CASE_ID,

mc.CASE_TITLE,

mc.CASE_REQ_AMOUNT AS goal_amount,

mc.CASE_COLL_AMOUNT AS raised_amount,

ROUND((mc.CASE_COLL_AMOUNT / NULLIF(mc.CASE_REQ_AMOUNT,0))\*100,0) AS progress_percentage,

mc.CASE_STATUS,

(SELECT MAX(HIS_UPDATED_AT)

FROM MED_CASE_HISTORY

WHERE CASE_ID = mc.CASE_ID

AND FIELD_UPDATED = 'CASE_STATUS'

AND NEW_VALUE = 'approved') AS approved_date

FROM MEDICAL_CASE mc

JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID

WHERE p.USER_ID = ?

ORDER BY mc.CASE_CREATED_AT DESC

");

\$stmt->execute(\[\$userId\]);

\$myCases = \$stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------

// 5️⃣ Send JSON response

// -------------------

\$data = \[

'user_name' => \$userName,

'summary' => \$summary,

'my_donations' => \$myDonations,

'my_cases' => \$myCases

\];

header('Content-Type: application/json');

echo json_encode(\$data);

} catch (Exception \$e) {

http_response_code(500);

echo json_encode(\['error' => \$e->getMessage()\]);

}

HOME SQL

Home fe sql

**Home page**

**1- Number of donors who made at least one donation**

SELECT COUNT(DISTINCT DONOR_ID) AS donating_donors

FROM DONATION;

2- **Total amount of all donations**

SELECT SUM(DONATION_AMOUNT) AS total_donations

FROM DONATION;

home_stats.php

<?php

require 'db.php';

try {

// Total donations (all sources)

\$stmt = \$pdo->query("SELECT COALESCE(SUM(DONATION_AMOUNT),0) AS total_donated FROM DONATION");

\$totalDonated = \$stmt->fetchColumn();

// Total donors

\$stmt = \$pdo->query("SELECT COUNT(DISTINCT DONOR_ID) AS total_donors FROM DONATION");

\$totalDonors = \$stmt->fetchColumn();

// Total cases and funded cases

\$stmt = \$pdo->query("SELECT COUNT(\*) FROM MEDICAL_CASE");

\$totalCases = \$stmt->fetchColumn();

\$stmt = \$pdo->query("SELECT COUNT(\*) FROM MEDICAL_CASE WHERE CASE_STATUS IN ('approved','completed')");

\$fundedCases = \$stmt->fetchColumn();

// Total campaigns and funded campaigns

\$stmt = \$pdo->query("SELECT COUNT(\*) FROM CAMPAIGN");

\$totalCampaigns = \$stmt->fetchColumn();

\$stmt = \$pdo->query("SELECT COUNT(\*) FROM CAMPAIGN WHERE CAMP_IS_ACTIVE=0");

\$fundedCampaigns = \$stmt->fetchColumn();

// Success rate calculation

\$successRate = 0;

if(\$totalCases + \$totalCampaigns > 0){

\$successRate = round(((\$fundedCases + \$fundedCampaigns)/(\$totalCases + \$totalCampaigns))\*100,1);

}

echo json_encode(\[

'total_donated'=>\$totalDonated,

'total_donors'=>\$totalDonors,

'total_cases_funded'=>\$fundedCases,

'success_rate'=>\$successRate

\]);

} catch(Exception \$e){

http_response_code(500);

echo json_encode(\['error'=>\$e->getMessage()\]);

}

home_featured_cases.php

<?php

require 'db.php';

try {

\$stmt = \$pdo->query("

SELECT mc.CASE_ID, mc.CASE_TITLE, mc.CASE_DESCRIPTION, mc.CASE_REQ_AMOUNT,

mc.CASE_COLL_AMOUNT, mc.CASE_STATUS,

COUNT(DISTINCT d.DONOR_ID) AS num_donors,

p.PAT_FNAME, p.PAT_LNAME

FROM MEDICAL_CASE mc

LEFT JOIN DONATION d ON mc.CASE_ID = d.CASE_ID

JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID

WHERE mc.CASE_STATUS IN ('approved','active')

GROUP BY mc.CASE_ID

ORDER BY mc.CASE_CREATED_AT DESC

LIMIT 3

");

\$cases = \$stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(\$cases);

} catch(Exception \$e){

http_response_code(500);

echo json_encode(\['error'=>\$e->getMessage()\]);

}

home_featured_campaigns.php

<?php

require 'db.php';

try {

\$stmt = \$pdo->query("

SELECT c.CAMP_ID, c.CAMP_TITLE, c.CAMP_DESCRIPTION, c.TARGET_AMOUNT, c.NUM_PEOPLE,

c.START_DATE, c.END_DATE,

COALESCE(SUM(d.DONATION_AMOUNT),0) AS raised_amount,

COUNT(DISTINCT d.DONOR_ID) AS num_donors,

o.ORG_NAME

FROM CAMPAIGN c

LEFT JOIN DONATION d ON c.CAMP_ID = d.CAMP_ID

JOIN ORGANIZATION o ON c.ORG_ID = o.ORG_ID

WHERE c.CAMP_IS_ACTIVE=1

GROUP BY c.CAMP_ID

ORDER BY c.START_DATE DESC

LIMIT 3

");

\$campaigns = \$stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(\$campaigns);

} catch(Exception \$e){

http_response_code(500);

echo json_encode(\['error'=>\$e->getMessage()\]);

}

home_partners.php

<?php

require 'db.php';

try {

\$stmt = \$pdo->query("

SELECT

SUM(CASE WHEN PROVIDER_TYPE='Hospital' THEN 1 ELSE 0 END) AS total_hospitals,

SUM(CASE WHEN PROVIDER_TYPE='Pharmacy' THEN 1 ELSE 0 END) AS total_pharmacies,

COALESCE(SUM(pd.VALUE),0) AS total_provider_donations

FROM MEDICAL_PROVIDER mp

LEFT JOIN PROVIDER_DONATION pd ON mp.PROVIDER_ID=pd.PROVIDER_ID

");

\$partners = \$stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode(\$partners);

} catch(Exception \$e){

http_response_code(500);

echo json_encode(\['error'=>\$e->getMessage()\]);

}

cases_form.php

<?php

session_start();

require 'db.php'; // PDO connection

if (!isset(\$\_SESSION\['user_id'\])) exit(json_encode(\['success'=>false,'error'=>'Login required'\]));

\$userId = \$\_SESSION\['user_id'\];

\$caseId = \$\_POST\['case_id'\] ?? null;

if (!\$caseId) exit(json_encode(\['success'=>false,'error'=>'Case ID required'\]));

// ============================

// Patient info

// ============================

\$patFName = trim(\$\_POST\['pat_fname'\] ?? '');

\$patLName = trim(\$\_POST\['pat_lname'\] ?? '');

\$patGender = \$\_POST\['pat_gender'\] ?? '';

\$patPhone = trim(\$\_POST\['pat_phone'\] ?? '');

\$patCity = trim(\$\_POST\['pat_city'\] ?? '');

\$patAge = \$\_POST\['pat_age'\] ?? '';

\$patEmail = trim(\$\_POST\['pat_email'\] ?? null);

\$isForSelf = isset(\$\_POST\['is_for_self'\]) ? 1 : 0;

// ============================

// Case info

// ============================

\$caseTitle = trim(\$\_POST\['case_title'\] ?? '');

\$caseDescription = trim(\$\_POST\['case_description'\] ?? '');

\$caseReqAmount = \$\_POST\['case_req_amount'\] ?? '';

\$caseUrgency = \$\_POST\['case_urgency'\] ?? '';

\$caseType = \$\_POST\['case_type'\] ?? '';

// ============================

// Treatment subtype

// ============================

\$treatmentType = trim(\$\_POST\['treatment_type'\] ?? '');

\$specialty = \$\_POST\['specialty'\] ?? '';

\$requiresHosp = isset(\$\_POST\['requires_hospitalization'\]) ? 1 : 0;

\$estimatedDuration = trim(\$\_POST\['estimated_duration'\] ?? null);

// ============================

// Medication subtype

// ============================

\$medicationName = trim(\$\_POST\['medication_name'\] ?? '');

\$dosage = trim(\$\_POST\['dosage'\] ?? '');

\$duration = trim(\$\_POST\['duration'\] ?? '');

\$hasPrescription = isset(\$\_POST\['has_prescription'\]) ? 1 : 0;

\$hospitalName = trim(\$\_POST\['hospital_name'\] ?? null);

// ============================

// Validate required fields

// ============================

\$requiredTextFields = \[\$patFName,\$patLName,\$patGender,\$patPhone,\$patCity,\$patAge,\$caseTitle,\$caseDescription,\$caseUrgency,\$caseType\];

foreach (\$requiredTextFields as \$field) {

if (\$field === '') exit(json_encode(\['success'=>false,'error'=>'Please fill in all required fields'\]));

}

if (!is_numeric(\$patAge) || \$patAge &lt;= 0) exit(json_encode(\['success'=&gt;false,'error'=>'Invalid patient age'\]));

if (!is_numeric(\$caseReqAmount) || \$caseReqAmount &lt; 50000) exit(json_encode(\['success'=&gt;false,'error'=>'Requested amount must be at least 50,000 SDG'\]));

// ============================

// Validate enums

// ============================

\$allowedGender = \['male','female'\];

\$allowedUrgency = \['low','medium','urgent'\];

\$allowedType = \['Treatment','Medication'\];

\$allowedSpecialty = \['Cardiology','Nephrology','Orthopedics','Oncology',

'Ophthalmology','Neurology','General Surgery',

'Pediatrics','Dermatology','Other'\];

if (!in_array(\$patGender, \$allowedGender)) exit(json_encode(\['success'=>false,'error'=>'Invalid gender'\]));

if (!in_array(\$caseUrgency, \$allowedUrgency)) exit(json_encode(\['success'=>false,'error'=>'Invalid urgency'\]));

if (!in_array(\$caseType, \$allowedType)) exit(json_encode(\['success'=>false,'error'=>'Invalid case type'\]));

if (\$caseType === 'Treatment' && !in_array(\$specialty, \$allowedSpecialty)) exit(json_encode(\['success'=>false,'error'=>'Invalid specialty'\]));

// ============================

// Transaction

// ============================

try {

\$pdo->beginTransaction();

// --- Get patient_id linked to this case ---

\$stmt = \$pdo->prepare("SELECT PATIENT_ID FROM MEDICAL_CASE WHERE CASE_ID=? AND USER_ID=?");

\$stmt->execute(\[\$caseId, \$userId\]);

\$patientId = \$stmt->fetchColumn();

if (!\$patientId) throw new Exception("Case not found or not owned by user");

// --- Update patient info ---

\$stmt = \$pdo->prepare("UPDATE PATIENT

SET PAT_FNAME=?, PAT_LNAME=?, PAT_GENDER=?, PAT_PHONE_NO=?, PAT_EMAIL=?, PAT_CITY=?, PAT_AGE=?, IS_FOR_SELF=?

WHERE PATIENT_ID=? AND USER_ID=?");

\$stmt->execute(\[\$patFName,\$patLName,\$patGender,\$patPhone,\$patEmail,\$patCity,\$patAge,\$isForSelf,\$patientId,\$userId\]);

// --- Update medical case ---

\$stmt = \$pdo->prepare("UPDATE MEDICAL_CASE

SET CASE_TITLE=?, CASE_DESCRIPTION=?, CASE_REQ_AMOUNT=?, CASE_URGENCY=?, CASE_TYPE=?

WHERE CASE_ID=? AND USER_ID=?");

\$stmt->execute(\[\$caseTitle,\$caseDescription,\$caseReqAmount,\$caseUrgency,\$caseType,\$caseId,\$userId\]);

// --- Update subtype ---

if (\$caseType === 'Treatment') {

\$stmt = \$pdo->prepare("UPDATE TREATMENT_CASE

SET TREATMENT_TYPE=?, SPECIALTY=?, REQUIRES_HOSPITALIZATION=?, ESTIMATED_DURATION=?

WHERE CASE_ID=?");

\$stmt->execute(\[\$treatmentType,\$specialty,\$requiresHosp,\$estimatedDuration,\$caseId\]);

} else {

\$stmt = \$pdo->prepare("UPDATE MEDICATION_CASE

SET MEDICATION_NAME=?, DOSAGE=?, DURATION=?, HAS_PRESCRIPTION=?, HOSPITAL_NAME=?

WHERE CASE_ID=?");

\$stmt->execute(\[\$medicationName,\$dosage,\$duration,\$hasPrescription,\$hospitalName,\$caseId\]);

}

\$pdo->commit();

echo json_encode(\['success'=>true,'case_id'=>\$caseId\]);

} catch(Exception \$e){

\$pdo->rollBack();

http_response_code(500);

echo json_encode(\['success'=>false,'error'=>\$e->getMessage()\]);

}

?>

CREATE TABLE USER (

\-- 2️⃣ PATIENT

CREATE TABLE PATIENT (

PATIENT_ID INT (11) AUTO_INCREMENT,

PAT_FNAME VARCHAR(50) NOT NULL,

PAT_LNAME VARCHAR(50) NOT NULL,

PAT_GENDER CHECK( PAT_GENDER IN ('male','female')) NOT NULL,

PAT_PHONE_NO VARCHAR(20) NOT NULL,

PAT_EMAIL VARCHAR(100),

PAT_CITY VARCHAR(50) NOT NULL,

PAT_AGE INT NOT NULL,

IS_FOR_SELF BOOLEAN NOT NULL DEFAULT 0,

USER_ID INT NOT NULL,

CONSTRAINT PATIENTpk PRIMARY KEY (PATIENT_ID),

CONSTRAINT PAT_USERfk FOREIGN KEY (USER_ID) REFERENCES USER(USER_ID)

);

\-- 3️⃣ MEDICAL_CASE

CREATE TABLE MEDICAL_CASE (

CASE_ID INT(11) AUTO_INCREMENT,

CASE_TITLE VARCHAR(150) NOT NULL,

CASE_DESCRIPTION TEXT NOT NULL,

CASE_REQ_AMOUNT DECIMAL(15,2) NOT NULL CHECK (CASE_REQ_AMOUNT >= 50000),

CASE_COLL_AMOUNT DECIMAL(15,2) DEFAULT 0,

CASE_STATUS VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (CASE_STATUS IN ('pending','approved','rejected','completed')),

CASE_URGENCY VARCHAR(20) NOT NULL CHECK (CASE_URGENCY IN ('low','medium','urgent')),

CASE_TYPE VARCHAR(20) NOT NULL CHECK (CASE_TYPE IN ('Treatment','Medication')),

CASE_CREATED_AT TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

PATIENT_ID INT NOT NULL,

CONSTRAINT MED_CASEpk PRIMARY KEY (CASE_ID),

CONSTRAINT MED_PATfk FOREIGN KEY (PATIENT_ID) REFERENCES PATIENT(PATIENT_ID)

);

\-- 4️⃣ TREATMENT_CASE

CREATE TABLE TREATMENT_CASE (

CASE_ID INT NOT NULL,

TREATMENT_TYPE VARCHAR(50) NOT NULL,

SPECIALTY VARCHAR(50) NOT NULL CHECK ( SPECIALTY IN ( 'Cardiology', 'Nephrology', 'Orthopedics', 'Oncology', 'Ophthalmology', 'Neurology', 'General Surgery', 'Pediatrics', 'Dermatology', 'Other'

)

),

REQUIRES_HOSPITALIZATION BOOLEAN NOT NULL DEFAULT 0,

ESTIMATED_DURATION VARCHAR(50),

CONSTRAINT TREATMENT_CASEpk PRIMARY KEY (CASE_ID),

CONSTRAINT TREATMENT_CASEfk FOREIGN KEY (CASE_ID) REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE

);

\-- 5️⃣ MEDICATION_CASE

CREATE TABLE MEDICATION_CASE (

CASE_ID INT NOT NULL,

MEDICATION_NAME VARCHAR(100) NOT NULL,

DOSAGE VARCHAR(50) NOT NULL,

DURATION VARCHAR(50) NOT NULL,

HAS_PRESCRIPTION BOOLEAN NOT NULL DEFAULT 0,

HOSPITAL_NAME VARCHAR(50),

CONSTRAINT MEDICATION_CASEpk PRIMARY KEY (CASE_ID),

CONSTRAINT MEDICATION_CASEfk FOREIGN KEY (CASE_ID) REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE

);

\-- 6️⃣ MEDICAL_FILE

CREATE TABLE MEDICAL_FILE (

FILE_ID INT(11) AUTO_INCREMENT,

FILE_NAME VARCHAR(255) NOT NULL,

FILE_PATH VARCHAR(255) NOT NULL,

FILE_TYPE VARCHAR(20) NOT NULL CHECK (FILE_TYPE IN ('image','video')),

CASE_ID INT NOT NULL,

CONSTRAINT MED_FILEpk PRIMARY KEY (FILE_ID),

CONSTRAINT MED_FILEfk FOREIGN KEY (CASE_ID) REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE

);

\-- 7️⃣ MED_CASE_HISTORY

CREATE TABLE MED_CASE_HISTORY (

HISTORY_ID INT(11) AUTO_INCREMENT,

FIELD_UPDATED VARCHAR(20) NOT NULL CHECK (FIELD_UPDATED IN ('CASE_STATUS','CASE_URGENCY')),

OLD_VALUE VARCHAR(100),

NEW_VALUE VARCHAR(100),

HIS_UPDATED_AT TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

HIS_UPDATED_BY VARCHAR(100) NOT NULL DEFAULT 'Eylaf',

CASE_ID INT NOT NULL,

CONSTRAINT MED_HISTORYpk PRIMARY KEY (HISTORY_ID),

CONSTRAINT MED_HISTORYfk FOREIGN KEY (CASE_ID) REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE

);

\-- 8️⃣ CASE_UPDATE

CREATE TABLE CASE_UPDATE (

UPDATE_ID INT(11) AUTO_INCREMENT,

UPDATE_CONTENT TEXT NOT NULL,

UPDATE_DATE TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

CREATED_BY VARCHAR(100) NOT NULL DEFAULT 'Eylaf',

IS_PUBLIC BOOLEAN NOT NULL DEFAULT 0,

CASE_ID INT NOT NULL,

CONSTRAINT CASE_UPDATEpk PRIMARY KEY (UPDATE_ID),

CONSTRAINT UPDATE_CASEfk FOREIGN KEY (CASE_ID) REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE

);

CREATE TRIGGER trg_med_case_audit

AFTER UPDATE ON MEDICAL_CASE

FOR EACH ROW

BEGIN

\-- Check CASE_STATUS change

IF NEW.CASE_STATUS <> OLD.CASE_STATUS THEN

INSERT INTO MED_CASE_HISTORY (

FIELD_UPDATED,

OLD_VALUE,

NEW_VALUE,

HIS_UPDATED_AT,

HIS_UPDATED_BY,

CASE_ID

) VALUES (

'CASE_STATUS',

OLD.CASE_STATUS,

NEW.CASE_STATUS,

NOW(),

'EYLAF',

NEW.CASE_ID

);

END

public_cases.php

**Cases page**

## **3- Number of funded cases**

SELECT COUNT(\*) AS funded_cases

FROM MEDICAL_CASE

WHERE CASE_STATUS = 'compeleted';

## **4-Total number of cases**

SELECT COUNT(\*) AS total_cases

FROM MEDICAL_CASE;

## **Total amount collected for cases ONLY**

SELECT SUM(CASE_COLL_AMOUNT) AS total_collected_for_cases

FROM MEDICAL_CASE;

**For Filtering**

## **Total number of urgent cases**

SELECT COUNT(\*) AS urgent_cases

FROM MEDICAL_CASE

WHERE CASE_URGENCY = 'urgent';

## **Cases by type (Treatment vs Medication)**

SELECT

CASE_TYPE,

COUNT(\*) AS total_cases

FROM MEDICAL_CASE

GROUP BY CASE_TYPE;

## **Treatment cases by specialty**

## SELECT

tc.SPECIALTY,

COUNT(\*) AS total_cases

FROM MEDICAL_CASE mc

JOIN TREATMENT_CASE tc ON mc.CASE_ID = tc.CASE_ID

GROUP BY tc.SPECIALTY;

## **Sorting cases: old → new OR new → old**

### **Old → New:**

SELECT \*

FROM MEDICAL_CASE

ORDER BY CASE_CREATED_AT ASC;

### **New → Old (most common default):**

SELECT \*

FROM MEDICAL_CASE

ORDER BY CASE_CREATED_AT DESC;

## **Cases funded less than 50%**

SELECT

CASE_ID,

CASE_TITLE,

CASE_REQ_AMOUNT,

CASE_COLL_AMOUNT,

ROUND((CASE_COLL_AMOUNT / CASE_REQ_AMOUNT) \* 100, 2) AS funded_percentage

FROM MEDICAL_CASE

WHERE (CASE_COLL_AMOUNT / CASE_REQ_AMOUNT) < 0.5;

## **Search functionality**

SELECT

mc.CASE_ID,

mc.CASE_TITLE,

mc.CASE_TYPE,

mc.CASE_URGENCY

FROM MEDICAL_CASE mc

WHERE mc.CASE_STATUS = 'approved'

AND mc.CASE_TITLE LIKE CONCAT('%', ?, '%')

ORDER BY mc.CASE_CREATED_AT DESC;

<?php

require_once 'db.php';

\$search = \$\_GET\['search'\] ?? '';

\$sort = \$\_GET\['sort'\] ?? 'new';

\$type_filter = \$\_GET\['type'\] ?? '';

\$urgent_only = isset(\$\_GET\['urgent'\]) ? 1 : 0;

\$less50 = isset(\$\_GET\['less50'\]) ? 1 : 0;

\$specialty = \$\_GET\['specialty'\] ?? '';

\$where = "mc.CASE_STATUS = 'approved'";

\$params = \[\];

\$types = "";

// Search

if (\$search !== '') {

\$where .= " AND mc.CASE_TITLE LIKE ?";

\$params\[\] = "%\$search%";

\$types .= "s";

}

// Type

if (\$type_filter !== '') {

\$where .= " AND mc.CASE_TYPE = ?";

\$params\[\] = \$type_filter;

\$types .= "s";

}

// Urgent

if (\$urgent_only) {

\$where .= " AND mc.CASE_URGENCY = 'urgent'";

}

// Less than 50%

if (\$less50) {

\$where .= " AND (mc.CASE_COLL_AMOUNT / NULLIF(mc.CASE_REQ_AMOUNT,0)) < 0.5";

}

// Specialty (only if Treatment)

if (\$specialty !== '') {

\$where .= " AND tc.SPECIALTY = ?";

\$params\[\] = \$specialty;

\$types .= "s";

}

\$order = (\$sort === 'old') ? "ASC" : "DESC";

\$sql = "

SELECT

mc.CASE_ID,

mc.CASE_TITLE,

LEFT(mc.CASE_DESCRIPTION, 120) AS short_description,

mc.CASE_TYPE,

mc.CASE_URGENCY,

mc.CASE_REQ_AMOUNT,

mc.CASE_COLL_AMOUNT,

ROUND((mc.CASE_COLL_AMOUNT / NULLIF(mc.CASE_REQ_AMOUNT,0))\*100, 0) AS progress_percentage,

p.PAT_CITY,

tc.SPECIALTY,

(

SELECT DATE_FORMAT(h.HIS_UPDATED_AT, '%b %d')

FROM MED_CASE_HISTORY h

WHERE h.CASE_ID = mc.CASE_ID

AND h.FIELD_UPDATED = 'CASE_STATUS'

AND h.NEW_VALUE = 'approved'

ORDER BY h.HIS_UPDATED_AT ASC

LIMIT 1

) AS approved_date,

(

SELECT GROUP_CONCAT(FILE_PATH SEPARATOR '|')

FROM MEDICAL_FILE mf

WHERE mf.CASE_ID = mc.CASE_ID

) AS images

FROM MEDICAL_CASE mc

JOIN PATIENT p ON mc.PATIENT_ID = p.PATIENT_ID

LEFT JOIN TREATMENT_CASE tc ON mc.CASE_ID = tc.CASE_ID

WHERE \$where

ORDER BY mc.CASE_CREATED_AT \$order

";

\$stmt = \$conn->prepare(\$sql);

if (\$params) {

\$stmt->bind_param(\$types, ...\$params);

}

\$stmt->execute();

\$cards = \$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

\$stmt->close();

cases_summary.php

\$summary = \[\];

\$summary\['total_cases'\] = \$conn

\->query("SELECT COUNT(\*) c FROM MEDICAL_CASE WHERE CASE_STATUS='approved'")

\->fetch_assoc()\['c'\];

\$summary\['urgent_cases'\] = \$conn

\->query("SELECT COUNT(\*) c FROM MEDICAL_CASE WHERE CASE_STATUS='approved' AND CASE_URGENCY='urgent'")

\->fetch_assoc()\['c'\];

\$summary\['total_collected'\] = \$conn

\->query("SELECT SUM(CASE_COLL_AMOUNT) s FROM MEDICAL_CASE WHERE CASE_STATUS='approved'")

\->fetch_assoc()\['s'\];

\$summary\['cases_by_type'\] = \$conn

\->query("SELECT CASE_TYPE, COUNT(\*) total FROM MEDICAL_CASE WHERE CASE_STATUS='approved' GROUP BY CASE_TYPE")

\->fetch_all(MYSQLI_ASSOC);

\$summary\['treatment_by_specialty'\] = \$conn

\->query("

SELECT tc.SPECIALTY, COUNT(\*) total

FROM MEDICAL_CASE mc

JOIN TREATMENT_CASE tc ON mc.CASE_ID = tc.CASE_ID

WHERE mc.CASE_STATUS='approved'

GROUP BY tc.SPECIALTY

")->fetch_all(MYSQLI_ASSOC);

echo json_encode(\['cards' => \$cards, 'summary' => \$summary\], JSON_PRETTY_PRINT);

case_details.php

**CASE PAGE INFO**

## **Query 1: Case basic info + type + specialty (if treatment) + description + urgency + percentage**

SELECT

mc.CASE_ID,

mc.CASE_TITLE,

mc.CASE_DESCRIPTION,

mc.CASE_TYPE,

mc.CASE_REQ_AMOUNT,

mc.CASE_COLL_AMOUNT,

mc.CASE_URGENCY,

ROUND((mc.CASE_COLL_AMOUNT / NULLIF(mc.CASE_REQ_AMOUNT,0))\*100, 0) AS progress_percentage,

/\* Specialty only if Treatment \*/

(

SELECT tc.SPECIALTY

FROM TREATMENT_CASE tc

WHERE tc.CASE_ID = mc.CASE_ID

) AS SPECIALTY

FROM MEDICAL_CASE mc

WHERE mc.CASE_ID = ?

AND mc.CASE_STATUS = 'approved';

**Query2: Fetch Patient city**

SELECT

(

SELECT p.PAT_CITY

FROM PATIENT p

WHERE p.PATIENT_ID = mc.PATIENT_ID

) AS city

FROM MEDICAL_CASE mc

WHERE mc.CASE_ID = ?;

## **Query 3: Number of donors for this case**

## SELECT

COUNT(DISTINCT DONOR_ID) AS number_of_donors

FROM DONATION

WHERE DONATION_TYPE = 'case'

AND CASE_ID = ?;

## **Query 4: Donation list for the case (anonymous-safe)**

SELECT

d.DONATION_AMOUNT,

d.DONATION_DATE,

d.IS_ANONYMOUS,

CASE

WHEN d.IS_ANONYMOUS = 1 THEN 'Anonymous'

ELSE (

SELECT CONCAT(dr.DONOR_FIRST_NAME, ' ', dr.DONOR_LAST_NAME)

FROM DONOR dr

WHERE dr.DONOR_ID = d.DONOR_ID

)

END AS donor_name

FROM DONATION d

WHERE d.DONATION_TYPE = 'case'

AND d.CASE_ID = ?

ORDER BY d.DONATION_DATE DESC

LIMIT 10;

## **Query 5: Recent Updates**

## SELECT UPDATE_DATE, UPDATE_CONTENT

FROM CASE_UPDATE

WHERE CASE_ID = ?

AND IS_PUBLIC = 1

ORDER BY UPDATE_DATE DESC;

## **Query: 6 to fetch providers + donated services**

SELECT

mp.PROVIDER_NAME,

pd.SERVICE_NAME,

pd.DONATION_TYPE,

pd.VALUE

FROM MEDICAL_PROVIDER mp

JOIN PROVIDER_DONATION pd

ON mp.PROVIDER_ID = pd.PROVIDER_ID

WHERE pd.IS_PUBLIC = 1

AND mp.PROVIDER_ID IN (

SELECT PROVIDER_ID

FROM CASE_PROVIDER

WHERE CASE_ID = ?

AND ASSIGNMENT_STATUS IN ('assigned','completed')

);

## **Query 7: fetch files**

## SELECT FILE_PATH, FILE_NAME, FILE_TYPE

FROM MEDICAL_FILE

WHERE CASE_ID = ?

ORDER BY FILE_ID ASC;

<?php

require_once 'db.php';

\$case_id = isset(\$\_GET\['case_id'\]) ? intval(\$\_GET\['case_id'\]) : 0;

if (\$case_id <= 0) {

http_response_code(400);

echo json_encode(\['error' => 'Invalid case ID'\]);

exit;

}

// ========================

// 1️⃣ Case info + city + specialty

// ========================

\$sql_case = "

SELECT

mc.CASE_ID,

mc.CASE_TITLE,

mc.CASE_DESCRIPTION,

mc.CASE_TYPE,

mc.CASE_REQ_AMOUNT,

mc.CASE_COLL_AMOUNT,

mc.CASE_URGENCY,

p.PAT_CITY AS city,

ROUND((mc.CASE_COLL_AMOUNT / NULLIF(mc.CASE_REQ_AMOUNT,0))\*100, 0) AS progress_percentage,

tc.SPECIALTY

FROM MEDICAL_CASE mc

JOIN PATIENT p ON p.PATIENT_ID = mc.PATIENT_ID

LEFT JOIN TREATMENT_CASE tc ON tc.CASE_ID = mc.CASE_ID

WHERE mc.CASE_ID = ?

AND mc.CASE_STATUS = 'approved'

";

\$stmt = \$conn->prepare(\$sql_case);

\$stmt->bind_param("i", \$case_id);

\$stmt->execute();

\$case_info = \$stmt->get_result()->fetch_assoc();

\$stmt->close();

if (!\$case_info) {

http_response_code(404);

echo json_encode(\['error' => 'Case not found or not approved'\]);

exit;

}

// ========================

// 2️⃣ Donor count

// ========================

\$sql_donors = "

SELECT COUNT(DISTINCT DONOR_ID) AS total_donors

FROM DONATION

WHERE DONATION_TYPE = 'case'

AND CASE_ID = ?

";

\$stmt = \$conn->prepare(\$sql_donors);

\$stmt->bind_param("i", \$case_id);

\$stmt->execute();

\$number_of_donors = \$stmt->get_result()->fetch_assoc()\['total_donors'\] ?? 0;

\$stmt->close();

// ========================

// 3️⃣ Donation list

// ========================

\$sql_donations = "

SELECT

d.DONATION_AMOUNT,

d.DONATION_DATE,

d.IS_ANONYMOUS,

CASE

WHEN d.IS_ANONYMOUS = 1 THEN 'Anonymous'

ELSE CONCAT(dr.DONOR_FIRST_NAME, ' ', dr.DONOR_LAST_NAME)

END AS donor_name

FROM DONATION d

LEFT JOIN DONOR dr ON dr.DONOR_ID = d.DONOR_ID

WHERE d.DONATION_TYPE = 'case'

AND d.CASE_ID = ?

ORDER BY d.DONATION_DATE DESC

LIMIT 10

";

\$stmt = \$conn->prepare(\$sql_donations);

\$stmt->bind_param("i", \$case_id);

\$stmt->execute();

\$donations = \$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

\$stmt->close();

// ========================

// 4️⃣ Case updates

// ========================

\$sql_updates = "

SELECT UPDATE_DATE, UPDATE_CONTENT

FROM CASE_UPDATE

WHERE CASE_ID = ?

AND IS_PUBLIC = 1

ORDER BY UPDATE_DATE DESC

";

\$stmt = \$conn->prepare(\$sql_updates);

\$stmt->bind_param("i", \$case_id);

\$stmt->execute();

\$updates = \$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

\$stmt->close();

// -----------------------------

// 6️⃣ Provider donations (public only)

// -----------------------------

\$sql_providers = "

SELECT

mp.PROVIDER_NAME,

pd.SERVICE_NAME,

pd.VALUE

FROM MEDICAL_PROVIDER mp

JOIN PROVIDER_DONATION pd ON mp.PROVIDER_ID = pd.PROVIDER_ID

WHERE pd.IS_PUBLIC = 1

AND mp.PROVIDER_ID IN (

SELECT PROVIDER_ID

FROM CASE_PROVIDER

WHERE CASE_ID = ?

AND ASSIGNMENT_STATUS IN ('assigned','completed')

)

";

\$stmt = \$conn->prepare(\$sql_providers);

\$stmt->bind_param("i", \$case_id);

\$stmt->execute();

\$result = \$stmt->get_result();

\$provider_donations = \$result->fetch_all(MYSQLI_ASSOC);

\$stmt->close();

// ========================

// 5️⃣ Uploaded files

// ========================

\$sql_files = "

SELECT FILE_PATH, FILE_NAME, FILE_TYPE

FROM MEDICAL_FILE

WHERE CASE_ID = ?

";

\$stmt = \$conn->prepare(\$sql_files);

\$stmt->bind_param("i", \$case_id);

\$stmt->execute();

\$files = \$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

\$stmt->close();

// -----------------------------

// 8️⃣ Combine all data

// -----------------------------

\$data = \[

'case_info' => \$case_info,

'updates' => \$case_updates,

'donations' => \$donation_list,

'total_donors' => \$total_donors,

'provider_donations' => \$provider_donations,

'files' => \$case_files

\];

// -----------------------------

// 9️⃣ Send JSON

// -----------------------------

header('Content-Type: application/json');

echo json_encode(\$data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)

submit_files.php

**Max 4 files per case  
**

**Max 10 MB per file**

<?php

session_start();

require 'db.php'; // PDO connection

header('Content-Type: application/json');

if (!isset(\$\_SESSION\['user_id'\])) {

http_response_code(401);

echo json_encode(\['error' => 'Login required'\]);

exit;

}

\$caseId = \$\_POST\['case_id'\] ?? null;

if (!\$caseId) {

http_response_code(400);

echo json_encode(\['error' => 'Case ID required'\]);

exit;

}

if (!isset(\$\_FILES\['files'\]) || empty(\$\_FILES\['files'\]\['name'\]\[0\])) {

http_response_code(400);

echo json_encode(\['error' => 'No files uploaded'\]);

exit;

}

\$files = \$\_FILES\['files'\];

\$allowedTypes = \['image/jpeg','image/png','image/gif','video/mp4','video/avi'\];

\$maxFileSize = 10 \* 1024 \* 1024; // 10 MB

\$maxFilesPerCase = 4;

// Count existing files for this case

\$stmt = \$pdo->prepare("SELECT COUNT(\*) FROM MEDICAL_FILE WHERE CASE_ID = ?");

\$stmt->execute(\[\$caseId\]);

\$existingFiles = (int)\$stmt->fetchColumn();

\$uploadDir = 'uploads/cases/';

if (!is_dir(\$uploadDir)) mkdir(\$uploadDir, 0755, true);

\$successCount = 0;

\$errors = \[\];

for (\$i = 0; \$i < count(\$files\['name'\]); \$i++) {

if (\$existingFiles + \$successCount >= \$maxFilesPerCase) {

\$errors\[\] = "Cannot upload more than \$maxFilesPerCase files per case";

break;

}

\$originalName = \$files\['name'\]\[\$i\];

\$fileTmp = \$files\['tmp_name'\]\[\$i\];

\$fileType = \$files\['type'\]\[\$i\];

\$fileError = \$files\['error'\]\[\$i\];

\$fileSize = \$files\['size'\]\[\$i\];

if (\$fileError !== 0) {

\$errors\[\] = "\$originalName failed to upload (error code \$fileError)";

continue;

}

if (!in_array(\$fileType, \$allowedTypes)) {

\$errors\[\] = "\$originalName has invalid file type";

continue;

}

if (\$fileSize > \$maxFileSize) {

\$errors\[\] = "\$originalName exceeds 10 MB limit";

continue;

}

\$ext = pathinfo(\$originalName, PATHINFO_EXTENSION);

\$uniqueName = \$caseId . '\_' . \$\_SESSION\['user_id'\] . '\_' . uniqid() . '.' . \$ext;

\$uploadPath = \$uploadDir . \$uniqueName;

if (!move_uploaded_file(\$fileTmp, \$uploadPath)) {

\$errors\[\] = "\$originalName failed to move to server";

continue;

}

\$dbFileType = strpos(\$fileType, 'image') !== false ? 'image' : 'video';

\$stmt = \$pdo->prepare("

INSERT INTO MEDICAL_FILE (FILE_NAME, FILE_PATH, FILE_TYPE, CASE_ID)

VALUES (?, ?, ?, ?)

");

\$stmt->execute(\[\$originalName, \$uploadPath, \$dbFileType, \$caseId\]);

\$successCount++;

}

\$response = \[

'uploaded' => \$successCount,

'errors' => \$errors

\];

echo json_encode(\$response);

delete_case.php

<?php

session_start();

require 'db.php';

if (!isset(\$\_SESSION\['user_id'\])) exit("Login required");

\$caseId = \$\_POST\['case_id'\] ?? null;

if (!\$caseId) exit("Case ID required");

try {

\$pdo->beginTransaction();

\$stmt = \$pdo->prepare("DELETE FROM MEDICAL_CASE WHERE CASE_ID=?");

\$stmt->execute(\[\$caseId\]);

\$pdo->commit();

echo json_encode(\['success'=>true\]);

} catch(Exception \$e){

\$pdo->rollBack();

http_response_code(500);

echo json_encode(\['success'=>false,'error'=>\$e->getMessage()\]);

}

?>

sql triggers

**Trigger to delete**

DELIMITER \$\$

CREATE TRIGGER trg_before_case_delete

BEFORE DELETE ON MEDICAL_CASE

FOR EACH ROW

BEGIN

\-- 1️⃣ Insert parent MEDICAL_CASE into backup table

INSERT INTO MEDICAL_CASE_HISTORY_BACKUP

(CASE_ID, CASE_TITLE, CASE_DESCRIPTION, CASE_REQ_AMOUNT, CASE_COLL_AMOUNT, CASE_STATUS, CASE_URGENCY, CASE_TYPE, PATIENT_ID, DELETED_AT)

VALUES

(OLD.CASE_ID, OLD.CASE_TITLE, OLD.CASE_DESCRIPTION, OLD.CASE_REQ_AMOUNT, OLD.CASE_COLL_AMOUNT, OLD.CASE_STATUS, OLD.CASE_URGENCY, OLD.CASE_TYPE, OLD.PATIENT_ID, NOW());

\-- 2️⃣ Copy treatment subtype if exists

INSERT INTO TREATMENT_CASE_BACKUP

(CASE_ID, TREATMENT_TYPE, SPECIALTY, REQUIRES_HOSPITALIZATION, ESTIMATED_DURATION, DELETED_AT)

SELECT CASE_ID, TREATMENT_TYPE, SPECIALTY, REQUIRES_HOSPITALIZATION, ESTIMATED_DURATION, NOW()

FROM TREATMENT_CASE

WHERE CASE_ID = OLD.CASE_ID;

\-- 3️⃣ Copy medication subtype if exists

INSERT INTO MEDICATION_CASE_BACKUP

(CASE_ID, MEDICATION_NAME, DOSAGE, DURATION, HAS_PRESCRIPTION, HOSPITAL_NAME, DELETED_AT)

SELECT CASE_ID, MEDICATION_NAME, DOSAGE, DURATION, HAS_PRESCRIPTION, HOSPITAL_NAME, NOW()

FROM MEDICATION_CASE

WHERE CASE_ID = OLD.CASE_ID;

\-- 4️⃣ Copy files if exist

INSERT INTO MEDICAL_FILE_BACKUP

(FILE_NAME, FILE_PATH, FILE_TYPE, CASE_ID, DELETED_AT)

SELECT FILE_NAME, FILE_PATH, FILE_TYPE, CASE_ID, NOW()

FROM MEDICAL_FILE

WHERE CASE_ID = OLD.CASE_ID;

END\$\$

DELIMITER ;

donor schema

CREATE TABLE DONOR (

DONOR_ID INT(7) AUTO_INCREMENT,

DONOR_FIRST_NAME VARCHAR(50) NOT NULL,

DONOR_LAST_NAME VARCHAR(50) NOT NULL,

DONOR_EMAIL VARCHAR(100) NOT NULL,

DONOR_PHONE VARCHAR(20),

DONOR_COUNTRY VARCHAR(50) NOT NULL,

USER_ID INT NOT NULL,

CONSTRAINT PK_DONOR PRIMARY KEY (DONOR_ID),

CONSTRAINT FK_DONOR_USER FOREIGN KEY (USER_ID) REFERENCES USER(USER_ID),

CONSTRAINT UQ_DONOR_USER UNIQUE (USER_ID)

);

CREATE TABLE DONATION (

DONATION_ID INT AUTO_INCREMENT,

DONATION_AMOUNT DECIMAL(15,2) NOT NULL,

DONATION_DATE TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

DONATION_TYPE ENUM('case','campaign','general') NOT NULL,

DONATION_FREQUENCY ENUM('one_time','monthly') NOT NULL DEFAULT 'one_time',

IS_ANONYMOUS BOOLEAN DEFAULT 0,

DONOR_ID INT NOT NULL,

PRIMARY KEY (DONATION_ID),

CONSTRAINT FK_DONATION_DONOR FOREIGN KEY (DONOR_ID) REFERENCES DONOR(DONOR_ID) ON DELETE CASCADE

);

CREATE TABLE PAYMENT_METHOD (

PAYMENT_ID INT AUTO_INCREMENT,

METHOD_TYPE ENUM('Credit/Debit Card','Visa') NOT NULL,

CARD_NUM VARCHAR(20) NOT NULL,

CVV VARCHAR(4) NOT NULL,

EXPIRY_DATE DATE NOT NULL,

DONATION_ID INT NOT NULL,

CONSTRAINT PK_PAYMENT PRIMARY KEY (PAYMENT_ID),

CONSTRAINT FK_PAYMENT_DONATION FOREIGN KEY (DONATION_ID)

REFERENCES DONATION(DONATION_ID) ON DELETE CASCADE

);

CREATE TABLE CASE_DONATION (

CASE_ID INT NOT NULL,

DONATION_ID INT NOT NULL,

NOTES TEXT, -- optional notes about the donation

PRIMARY KEY (CASE_ID, DONATION_ID),

CONSTRAINT FK_CASE_DONATION_CASE FOREIGN KEY (CASE_ID)

REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE,

CONSTRAINT FK_CASE_DONATION_DONATION FOREIGN KEY (DONATION_ID)

REFERENCES DONATION(DONATION_ID) ON DELETE CASCADE

);

\-- 1. DONOR TABLE

CREATE TABLE DONOR (

DONOR_ID INT,

DONOR_FIRST_NAME VARCHAR(50) NOT NULL,

DONOR_LAST_NAME VARCHAR(50) NOT NULL,

DONOR_EMAIL VARCHAR(100),

DONOR_PHONE VARCHAR(20),

DONOR_COUNTRY VARCHAR(50),

USER_ID INT,

CONSTRAINT PK_DONOR PRIMARY KEY (DONOR_ID),

CONSTRAINT FK_DONOR_USER FOREIGN KEY (USER_ID) REFERENCES USER(USER_ID),

CONSTRAINT UQ_DONOR_USER UNIQUE (USER_ID)

);

\-- 2. DONATION TABLE (Supertype)

CREATE TABLE DONATION (

DONATION_ID INT,

DONOR_ID INT NOT NULL,

DONATION_AMOUNT DECIMAL(10, 2) NOT NULL,

DONATION_DATE DATE DEFAULT CURRENT_TIMESTAMP,

IS_ANONYMOUS BOOLEAN DEFAULT 0,

DONATION_FREQUENCY VARCHAR(15) NOT NULL,

DONATION_TYPE VARCHAR(15) NOT NULL,

\-- Constraints

CONSTRAINT PK_DONATION PRIMARY KEY (DONATION_ID),

CONSTRAINT FK_DONATION_DONOR FOREIGN KEY (DONOR_ID) REFERENCES DONOR(DONOR_ID),

CONSTRAINT CHK_DONATION_FREQ CHECK (DONATION_FREQUENCY IN ('one time', 'monthly')),

CONSTRAINT CHK_DONATION_TYPE CHECK (DONATION_TYPE IN ('general', 'campaign', 'case'))

);

CREATE TABLE CAMPAIGN_DONATION (

DONATION_ID INT NOT NULL,

CAMP_ID INT NOT NULL,

COMMENTS TEXT,

\-- Constraints

CONSTRAINT PK_CAMP_DONATION PRIMARY KEY (DONATION_ID),

CONSTRAINT FK_CAMPAIGN_ID FOREIGN KEY (CAMP_ID)

REFERENCES CAMPAIGN(CAMP_ID)

ON DELETE CASCADE

);

\-- 4. CASE_DONATION TABLE (Subtype of DONATION)

CREATE TABLE CASE_DONATION (

DONATION_ID INT NOT NULL,

CASE_ID INT NOT NULL,

NOTES TEXT,

\-- Constraints

CONSTRAINT PK_CASE_DONATION PRIMARY KEY (DONATION_ID),

CONSTRAINT FK_CASE_ID FOREIGN KEY (CASE_ID)

REFERENCES MEDICAL_CASE(CASE_ID)

ON DELETE CASCADE

);

\-- 5. PAYMENT_METHOD TABLE

CREATE TABLE PAYMENT_METHOD (

PAYMENT_ID INT,

DONATION_ID INT NOT NULL,

METHOD_TYPE VARCHAR(20),

CARD_NUM VARCHAR(16),

CVV VARCHAR(4),

EXPIRY_DATE DATE,

\-- Constraints

CONSTRAINT PK_PAYMENT PRIMARY KEY (PAYMENT_ID),

CONSTRAINT FK_PAYMENT_DONATION FOREIGN KEY (DONATION_ID) REFERENCES DONATION(DONATION_ID)

);

process_donation.php

<?php

include 'db.php';

// 1. Get POST data

\$donationType = \$\_POST\['donation_type'\]; // 'case', 'campaign', 'general'

\$relatedID = \$\_POST\['related_id'\] ?? null; // CASE_ID or CAMP_ID

\$donationFrequency = \$\_POST\['donation_frequency'\]; // 'one_time' or 'monthly'

\$donationAmount = \$\_POST\['donation_amount'\];

\$donorFirstName = \$\_POST\['donor_first_name'\];

\$donorLastName = \$\_POST\['donor_last_name'\];

\$donorEmail = \$\_POST\['donor_email'\];

\$donorPhone = \$\_POST\['donor_phone'\];

\$donorCountry = \$\_POST\['donor_country'\];

\$isAnonymous = isset(\$\_POST\['is_anonymous'\]) ? 1 : 0;

// Payment info

\$paymentMethod = \$\_POST\['payment_method'\]; // 'Credit/Debit Card' or 'Visa'

\$cardNum = \$\_POST\['card_num'\];

\$cvv = \$\_POST\['cvv'\];

\$expiryDate = \$\_POST\['expiry_date'\];

// Optional: if user is logged in, you can pass USER_ID, otherwise null

\$userID = \$\_POST\['user_id'\] ?? null;

try {

\$pdo->beginTransaction();

// 2. Insert donor

\$stmt = \$pdo->prepare("INSERT INTO DONOR (DONOR_FIRST_NAME, DONOR_LAST_NAME, DONOR_EMAIL, DONOR_PHONE, DONOR_COUNTRY, USER_ID)

VALUES (?, ?, ?, ?, ?, ?)");

\$stmt->execute(\[\$donorFirstName, \$donorLastName, \$donorEmail, \$donorPhone, \$donorCountry, \$userID\]);

\$donorID = \$pdo->lastInsertId();

// 3. Insert donation

\$stmt = \$pdo->prepare("INSERT INTO DONATION (DONATION_AMOUNT, DONATION_TYPE, DONATION_FREQUENCY, IS_ANONYMOUS, DONOR_ID)

VALUES (?, ?, ?, ?, ?)");

\$stmt->execute(\[\$donationAmount, \$donationType, \$donationFrequency, \$isAnonymous, \$donorID\]);

\$donationID = \$pdo->lastInsertId();

// 4. Insert payment

\$stmt = \$pdo->prepare("INSERT INTO PAYMENT_METHOD (DONATION_ID, METHOD_TYPE, CARD_NUM, CVV, EXPIRY_DATE)

VALUES (?, ?, ?, ?, ?)");

\$stmt->execute(\[\$donationID, \$paymentMethod, \$cardNum, \$cvv, \$expiryDate\]);

// 5. Insert into subtype table if needed

if (\$donationType == 'case' && \$relatedID) {

\$stmt = \$pdo->prepare("INSERT INTO CASE_DONATION (CASE_ID, DONATION_ID) VALUES (?, ?)");

\$stmt->execute(\[\$relatedID, \$donationID\]);

} elseif (\$donationType == 'campaign' && \$relatedID) {

\$stmt = \$pdo->prepare("INSERT INTO CAMPAIGN_DONATION (CAMP_ID, DONATION_ID) VALUES (?, ?)");

\$stmt->execute(\[\$relatedID, \$donationID\]);

}

\$pdo->commit();

echo json_encode(\['status' => 'success', 'message' => 'Donation submitted successfully'\]);

} catch (Exception \$e) {

\$pdo->rollBack();

echo json_encode(\['status' => 'error', 'message' => \$e->getMessage()\]);

}

donate.php

<?php

include 'db.php';

// Get donation context (case, campaign, general)

\$donationType = \$\_GET\['type'\] ?? 'general'; // 'case', 'campaign', 'general'

\$id = \$\_GET\['id'\] ?? null; // case ID or campaign ID if applicable

\$title = "General Fund";

if (\$donationType == 'case' && \$id) {

\$stmt = \$pdo->prepare("SELECT CASE_TITLE FROM MEDICAL_CASE WHERE CASE_ID = ?");

\$stmt->execute(\[\$id\]);

\$row = \$stmt->fetch(PDO::FETCH_ASSOC);

if (\$row) \$title = \$row\['CASE_TITLE'\];

} elseif (\$donationType == 'campaign' && \$id) {

\$stmt = \$pdo->prepare("SELECT CAMP_TITLE FROM CAMPAIGN WHERE CAMP_ID = ?");

\$stmt->execute(\[\$id\]);

\$row = \$stmt->fetch(PDO::FETCH_ASSOC);

if (\$row) \$title = \$row\['CAMP_TITLE'\];

}

// Return JSON for frontend to render the donation card

echo json_encode(\[

'donationType' => \$donationType,

'id' => \$id,

'title' => \$title

\]);

?>

medical provider

CREATE TABLE MEDICAL_PROVIDER (

PROVIDER_ID INT(7) AUTO_INCREMENT,

PROVIDER_NAME VARCHAR(255) NOT NULL,

PROVIDER_TYPE VARCHAR(30) NOT NULL,

LICENSE_NUMBER VARCHAR(50) NOT NULL UNIQUE,

PROVIDER_PHONE VARCHAR(20),

PROVIDER_EMAIL VARCHAR(100),

PROVIDER_ADDRESS VARCHAR(255),

IS_ACTIVE BOOLEAN NOT NULL DEFAULT 1,

PROV_CREATED_AT TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

CONSTRAINT MED_PROVpk PRIMARY KEY (PROVIDER_ID),

CONSTRAINT CHK_PROV_TYPE

CHECK (PROVIDER_TYPE IN ('Hospital'','Pharmacy'))

);

CREATE TABLE CASE_PROVIDER (

CASE_ID INT NOT NULL,

PROVIDER_ID INT NOT NULL,

ASSIGNMENT_STATUS VARCHAR(30) NOT NULL DEFAULT 'pending',

ASSIGNED_AT TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

UPDATED_BY INT NOT NULL DEFAULT 'Raihana',

CONSTRAINT CASE_PROVIDERpk PRIMARY KEY (CASE_ID, PROVIDER_ID),

CONSTRAINT CP_CASEfk FOREIGN KEY (CASE_ID)

REFERENCES MEDICAL_CASE(CASE_ID) ON DELETE CASCADE,

CONSTRAINT CP_PROVIDERfk FOREIGN KEY (PROVIDER_ID)

REFERENCES MEDICAL_PROVIDER(PROVIDER_ID) ON DELETE CASCADE,

CONSTRAINT CHK_ASSIGN_STATUS

CHECK (ASSIGNMENT_STATUS IN ('pending', 'assigned','rejected','completed'))

);

CREATE TABLE DOCTOR (

DOCTOR_NUM VARCHAR(50) AUTO_INCREMENT,

PROVIDER_ID INT NOT NULL,

DOCTOR_NAME VARCHAR(255) NOT NULL,

SPECIALITY VARCHAR(50) NOT NULL,

CREATED_AT TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

CONSTRAINT PK_DOCTOR PRIMARY KEY (DOCTOR_NUM),

CONSTRAINT DOCTOR_PROVfk FOREIGN KEY (PROVIDER_ID)

REFERENCES MEDICAL_PROVIDER(PROVIDER_ID) ON DELETE CASCADE,

CONSTRAINT CHK_DOC_SPECIALITY CHECK (

SPECIALITY IN (

'Cardiology','Neurology','Orthopedics','Oncology',

'Pediatrics','General Surgery','Dermatology','Other'

)

)

);

CREATE TABLE PROVIDER_DONATION (

PRV_DONATION_ID INT(7) AUTO_INCREMENT,

SERVICE_NAME VARCHAR(255) NOT NULL,

SERVICE_TYPE VARCHAR(30) NOT NULL,

COVERAGE_TYPE VARCHAR(30) NOT NULL,

VALUE DECIMAL(15,2) NOT NULL,

IS_PUBLIC BOOLEAN NOT NULL DEFAULT 1,

PROVIDER_ID INT NOT NULL,

CONSTRAINT PK_PROVIDER_DONATION PRIMARY KEY (PRV_DONATION_ID),

CONSTRAINT FK_PD_PROVIDER FOREIGN KEY (PROVIDER_ID)

REFERENCES MEDICAL_PROVIDER(PROVIDER_ID) ON DELETE CASCADE,

CONSTRAINT CHK_SERVICE_TYPE CHECK (

SERVICE_TYPE IN ('Treatment','Medication')

),

CONSTRAINT CHK_COV_TYPE CHECK (

COVERAGE_TYPE IN ('Full Donation','Partial Donation')

),

CONSTRAINT CHK_SERVICE_VALUE CHECK (VALUE > 0)

);

get_cases.php

<?php

require 'db.php';

\$providerType = \$\_GET\['provider_type'\]; // hospital | pharmacy

if (\$providerType === 'pharmacy') {

\$stmt = \$pdo->prepare("

SELECT CASE_ID, CASE_TITLE

FROM MEDICAL_CASE

WHERE CASE_TYPE = 'Medication'

AND CASE_STATUS = 'Active'

");

} else {

\$stmt = \$pdo->prepare("

SELECT CASE_ID, CASE_TITLE

FROM MEDICAL_CASE

WHERE CASE_STATUS = 'approved'

");

}

\$stmt->execute();

echo json_encode(\$stmt->fetchAll(PDO::FETCH_ASSOC));

submit_provider_support.php

<?php

require 'db.php';

try {

\$pdo->beginTransaction();

\$caseId = \$\_POST\['case_id'\] ?? null;

if (!\$caseId) throw new Exception("Case ID required");

// =========================

// 1️⃣ Provider (reuse if exists)

// =========================

\$stmt = \$pdo->prepare("

SELECT PROVIDER_ID

FROM MEDICAL_PROVIDER

WHERE LICENSE_NUMBER = ?

");

\$stmt->execute(\[\$\_POST\['license_number'\]\]);

\$provider = \$stmt->fetch(PDO::FETCH_ASSOC);

if (\$provider) {

\$providerId = \$provider\['PROVIDER_ID'\];

// Optional: update provider info if user submitted new details

\$stmt = \$pdo->prepare("

UPDATE MEDICAL_PROVIDER

SET PROVIDER_NAME=?, PROVIDER_TYPE=?, PROVIDER_PHONE=?, PROVIDER_EMAIL=?, PROVIDER_ADDRESS=?

WHERE PROVIDER_ID=?

");

\$stmt->execute(\[

\$\_POST\['provider_name'\],

\$\_POST\['provider_type'\],

\$\_POST\['phone'\],

\$\_POST\['email'\],

\$\_POST\['address'\],

\$providerId

\]);

} else {

\$stmt = \$pdo->prepare("

INSERT INTO MEDICAL_PROVIDER

(PROVIDER_NAME, PROVIDER_TYPE, LICENSE_NUMBER,

PROVIDER_PHONE, PROVIDER_EMAIL, PROVIDER_ADDRESS)

VALUES (?,?,?,?,?,?)

");

\$stmt->execute(\[

\$\_POST\['provider_name'\],

\$\_POST\['provider_type'\],

\$\_POST\['license_number'\],

\$\_POST\['phone'\],

\$\_POST\['email'\],

\$\_POST\['address'\]

\]);

\$providerId = \$pdo->lastInsertId();

}

// =========================

// 2️⃣ Provider Donation

// =========================

\$stmt = \$pdo->prepare("

INSERT INTO PROVIDER_DONATION

(SERVICE_NAME, SERVICE_TYPE, COVERAGE_TYPE,

VALUE, IS_PUBLIC, PROVIDER_ID,

DOCTOR_NAME, SPECIALITY)

VALUES (?,?,?,?,1,?,?,?)

");

\$stmt->execute(\[

\$\_POST\['service_name'\],

\$\_POST\['service_type'\], // Medication / Treatment

\$\_POST\['coverage_type'\], // FULL / PARTIAL

\$\_POST\['estimated_value'\],

\$providerId,

\$\_POST\['doctor_name'\],

\$\_POST\['speciality'\]

\]);

// =========================

// 3️⃣ Link provider to case (if not already linked)

// =========================

\$stmt = \$pdo->prepare("

SELECT 1 FROM CASE_PROVIDER

WHERE CASE_ID=? AND PROVIDER_ID=?

");

\$stmt->execute(\[\$caseId, \$providerId\]);

\$exists = \$stmt->fetchColumn();

if (!\$exists) {

\$stmt = \$pdo->prepare("

INSERT INTO CASE_PROVIDER

(CASE_ID, PROVIDER_ID)

VALUES (?,?)

");

\$stmt->execute(\[\$caseId, \$providerId\]);

}

\$pdo->commit();

echo json_encode(\["status" => "success"\]);

} catch (Exception \$e) {

\$pdo->rollBack();

echo json_encode(\["status" => "error", "message" => \$e->getMessage()\]);

}

delete_provider_donation.php

<?php

require 'db.php';

\$stmt = \$pdo->prepare("

DELETE FROM PROVIDER_DONATION

WHERE PRV_DONATION_ID = ?

");

\$stmt->execute(\[\$\_POST\['donation_id'\]\]);

echo json_encode(\["status" => "deleted"\]);

featured_providers.php

<?php

require 'db.php';

\$stmt = \$pdo->prepare("

SELECT

mp.PROVIDER_ID,

mp.PROVIDER_NAME,

mp.PROVIDER_TYPE,

mp.PROVIDER_ADDRESS,

COUNT(DISTINCT cp.CASE_ID) AS total_cases,

SUM(pd.VALUE) AS total_value

FROM MEDICAL_PROVIDER mp

JOIN CASE_PROVIDER cp ON mp.PROVIDER_ID = cp.PROVIDER_ID

JOIN PROVIDER_DONATION pd ON mp.PROVIDER_ID = pd.PROVIDER_ID

GROUP BY mp.PROVIDER_ID

");

\$stmt->execute();

echo json_encode(\$stmt->fetchAll(PDO::FETCH_ASSOC));

//for total donation value

\$stmt = \$pdo->query("

SELECT SUM(VALUE) AS total_donated

FROM PROVIDER_DONATION

");

\$total = \$stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode(\$total);

sql queries

## **1️⃣ PROVIDER_DONATION_LOG Table**

We want a **history table** to capture changes (update or delete) **automatically**. Here's a solid structure:

CREATE TABLE PROVIDER_DONATION_LOG (

LOG_ID INT AUTO_INCREMENT PRIMARY KEY,

PRV_DONATION_ID INT,

PROVIDER_ID INT,

CASE_ID INT,

SERVICE_NAME VARCHAR(255),

SERVICE_TYPE VARCHAR(50),

COVERAGE_TYPE VARCHAR(30),

VALUE DECIMAL(15,2),

ACTION CHECK('DELETE','UPDATE') NOT NULL,

);

## **2️⃣ Triggers in SQL**

**Important:** MySQL triggers **cannot access PHP sessions**, so you cannot directly store ACTION_BY automatically in SQL. But triggers can **log the old data**.

### **2a. Trigger for DELETE**

DELIMITER //

CREATE TRIGGER trg_provider_donation_delete

BEFORE DELETE ON PROVIDER_DONATION

FOR EACH ROW

BEGIN

INSERT INTO PROVIDER_DONATION_LOG

(PRV_DONATION_ID, PROVIDER_ID, CASE_ID, SERVICE_NAME, SERVICE_TYPE,COVERAGE_TYPE, VALUE, ACTION)

VALUES

(OLD.PRV_DONATION_ID, OLD.PROVIDER_ID, OLD.CASE_ID, OLD.SERVICE_NAME, OLD.SERVICE_TYPE, OLD.COVERAGE_TYPE, OLD.VALUE, 'DELETE');

END;

//

DELIMITER ;

ORGANIZATIONS

**\-- 1️ ORGANIZATION**

CREATE TABLE ORGANIZATION (

ORG_ID INT(11) AUTO_INCREMENT,

ORG_NAME VARCHAR(150) NOT NULL,

ORG_TYPE VARCHAR(100) CHECK ( (ORG_TYPE) IN ( 'NGO',

'Charity',

'Government Health Agency',

'Hospital / Medical Center',

'Foundation',

'Non-Profit Organization',

'Community Organization',

'International NGO'

)

NOT NULL,

ORG_INFO TEXT NOT NULL,

ORG_NO VARCHAR(50) NOT NULL UNIQUE,

ORG_IS_ACTIVE BOOLEAN NOT NULL DEFAULT 1,

CONSTRAINT PK_ORGANIZATION PRIMARY KEY (ORG_ID)

);

**\-- 2️ CAMPAIGN**

CREATE TABLE CAMPAIGN (

CAMP_ID INT(11) AUTO_INCREMENT,

CAMP_TITLE VARCHAR(150) NOT NULL,

CAMP_DESCRIPTION TEXT NOT NULL,

NUM_PEOPLE INT NOT NULL,

TARGET_AMOUNT DECIMAL(15,2) NOT NULL,

START_DATE DATE NOT NULL,

END_DATE DATE NOT NULL,

CAMP_IS_ACTIVE BOOLEAN NOT NULL DEFAULT 1,

ORG_ID INT NOT NULL,

CONSTRAINT PK_CAMPAIGN PRIMARY KEY (CAMP_ID),

CONSTRAINT FK_CAMPAIGN_ORG FOREIGN KEY (ORG_ID)

REFERENCES ORGANIZATION(ORG_ID) ON DELETE CASCADE

);

**\-- 3️ CAMPAIGN_EVENT**

CREATE TABLE CAMPAIGN_EVENT (

EVENT_ID INT(11) AUTO_INCREMENT,

EVENT_TITLE VARCHAR(150) NOT NULL,

EVENT_DATE DATE NOT NULL,

EVENT_LOCATION VARCHAR(255) NOT NULL,

EVENT_DESCRIPTION TEXT,

EVENT_CREATED_BY VARCHAR(30) NOT NULL DEFAULT 'Rim',

CAMP_ID INT NOT NULL,

CONSTRAINT PK_CAMPAIGN_EVENT PRIMARY KEY (EVENT_ID),

CONSTRAINT FK_CAMPAIGN_EVENT_CAMP FOREIGN KEY (CAMP_ID)

REFERENCES CAMPAIGN(CAMP_ID) ON DELETE CASCADE

);

campaign_details.php

## **Queries for Campaign Details Page**

### **Query 1: Campaign basic info + organization + main image**

SELECT

c.CAMP_ID,

c.CAMP_TITLE,

c.CAMP_DESCRIPTION,

c.TARGET_AMOUNT,

IFNULL(SUM(cd.DONATION_AMOUNT),0) AS collected_amount,

ROUND(IFNULL(SUM(cd.DONATION_AMOUNT)/c.TARGET_AMOUNT\*100,0),0) AS progress_percentage,

DATE_FORMAT(c.START_DATE, '%b %d, %Y') AS start_date,

DATE_FORMAT(c.END_DATE, '%b %d, %Y') AS end_date,

c.NUM_PEOPLE,

c.CAMP_IS_ACTIVE,

\-- Organization info

o.ORG_ID,

o.ORG_NAME,

o.ORG_TYPE,

o.ORG_INFO,

\-- Main campaign image (header)

(

SELECT cf.CAMP_FILE_PATH

FROM CAMPAIGN_FILE cf

WHERE cf.CAMP_ID = c.CAMP_ID

LIMIT 1

) AS campaign_image

FROM CAMPAIGN c

LEFT JOIN CAMPAIGN_DONATION cd ON cd.CAMP_ID = c.CAMP_ID

JOIN ORGANIZATION o ON o.ORG_ID = c.ORG_ID

WHERE c.CAMP_ID = ?

GROUP BY c.CAMP_ID;

###

### **Query 2: Campaign events (short info for cards)**

SELECT

EVENT_ID,

EVENT_TITLE,

EVENT_DATE,

EVENT_LOCATION,

EVENT_DESCRIPTION

FROM CAMPAIGN_EVENT

WHERE CAMP_ID = ?

ORDER BY EVENT_DATE ASC;

### **Query 3: Recent donors for this campaign**

SELECT

d.DONATION_AMOUNT,

d.DONATION_DATE,

d.IS_ANONYMOUS,

CASE

WHEN d.IS_ANONYMOUS = 1 THEN 'Anonymous'

ELSE (

SELECT CONCAT(dr.DONOR_FIRST_NAME,' ', dr.DONOR_LAST_NAME)

FROM DONOR dr

WHERE dr.DONOR_ID = d.DONOR_ID

)

END AS donor_name

FROM DONATION d

WHERE d.DONATION_TYPE = 'campaign'

AND d.CAMP_ID = ?

ORDER BY d.DONATION_DATE DESC

LIMIT 10;

<?php

require '../db.php';

\$camp_id = isset(\$\_GET\['camp_id'\]) ? intval(\$\_GET\['camp_id'\]) : 0;

if (\$camp_id <= 0) exit("Invalid Campaign ID");

// ========================

// Campaign main info

// ========================

\$sql = "

SELECT

c.CAMP_ID,

c.CAMP_TITLE,

c.CAMP_DESCRIPTION,

c.TARGET_AMOUNT,

IFNULL(SUM(d.DONATION_AMOUNT),0) AS collected_amount,

COUNT(DISTINCT d.DONOR_ID) AS total_donors

ROUND(IFNULL(SUM(d.DONATION_AMOUNT)/c.TARGET_AMOUNT\*100,0),0) AS progress_percentage,

DATE_FORMAT(c.START_DATE,'%b %d, %Y') AS start_date,

DATE_FORMAT(c.END_DATE,'%b %d, %Y') AS end_date,

c.NUM_PEOPLE,

o.ORG_NAME,

o.ORG_TYPE,

o.ORG_INFO

FROM CAMPAIGN c

JOIN ORGANIZATION o ON o.ORG_ID = c.ORG_ID

LEFT JOIN CAMPAIGN_DONATION cd ON cd.CAMP_ID = c.CAMP_ID

LEFT JOIN DONATION d ON d.DONATION_ID = cd.DONATION_ID

WHERE c.CAMP_ID = ?

GROUP BY c.CAMP_ID

";

\$stmt = \$pdo->prepare(\$sql);

\$stmt->execute(\[\$camp_id\]);

\$campaign = \$stmt->fetch(PDO::FETCH_ASSOC);

if (!\$campaign) exit("Campaign not found");

// ========================

// Events

// ========================

\$sql_events = "

SELECT EVENT_ID, EVENT_TITLE, EVENT_DATE, EVENT_LOCATION, EVENT_DESCRIPTION

FROM CAMPAIGN_EVENT

WHERE CAMP_ID = ?

ORDER BY EVENT_DATE ASC

";

\$stmt = \$pdo->prepare(\$sql_events);

\$stmt->execute(\[\$camp_id\]);

\$events = \$stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================

// Recent donors

// ========================

\$sql_donors = "

SELECT

d.DONATION_AMOUNT,

d.DONATION_DATE,

d.IS_ANONYMOUS,

CASE

WHEN d.IS_ANONYMOUS = 1 THEN 'Anonymous'

ELSE CONCAT(dr.DONOR_FIRST_NAME,' ',dr.DONOR_LAST_NAME)

END AS donor_name

FROM DONATION d

JOIN DONOR dr ON dr.DONOR_ID = d.DONOR_ID

JOIN CAMPAIGN_DONATION cd ON cd.DONATION_ID = d.DONATION_ID

WHERE cd.CAMP_ID = ?

ORDER BY d.DONATION_DATE DESC

LIMIT 10

";

\$stmt = \$pdo->prepare(\$sql_donors);

\$stmt->execute(\[\$camp_id\]);

\$donors = \$stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');

echo json_encode(\[

'campaign' => \$campaign,

'events' => \$events,

'recent_donors' => \$donors

\]);

campaigns.php

## **Queries  
A. Total active campaigns**

SELECT COUNT(\*) AS total_active_campaigns

FROM CAMPAIGN

WHERE CAMP_IS_ACTIVE = 1;

### **B. Total amount raised (campaigns only)**

SELECT IFNULL(SUM(DONATION_AMOUNT),0) AS total_raised

FROM DONATION

WHERE DONATION_TYPE = 'campaign';

### **C. Total donors for campaigns**

SELECT COUNT(DISTINCT DONOR_ID) AS total_campaign_donors

FROM DONATION

WHERE DONATION_TYPE = 'campaign';

### **D. Average progress of active campaigns**

SELECT

ROUND(AVG(progress), 0) AS avg_progress

FROM (

SELECT

(IFNULL(SUM(d.DONATION_AMOUNT),0) / c.TARGET_AMOUNT) \* 100 AS progress

FROM CAMPAIGN c

LEFT JOIN DONATION d

ON d.CAMP_ID = c.CAMP_ID

AND d.DONATION_TYPE = 'campaign'

WHERE c.CAMP_IS_ACTIVE = 1

GROUP BY c.CAMP_ID

) t;

## **E. Search campaigns**

SELECT

CAMP_ID,

CAMP_TITLE

FROM CAMPAIGN

WHERE CAMP_IS_ACTIVE = 1

AND CAMP_TITLE LIKE CONCAT('%', ?, '%')

ORDER BY START_DATE DESC;

**Campaign cards query**

SELECT

c.CAMP_ID,

c.CAMP_TITLE,

LEFT(c.CAMP_DESCRIPTION, 120) AS short_description,

DATE_FORMAT(c.START_DATE, '%b %d') AS start_date,

c.NUM_PEOPLE,

o.ORG_NAME,

ROUND(IFNULL(SUM(d.DONATION_AMOUNT),0) / c.TARGET_AMOUNT \* 100, 0)

AS progress_percentage,

FROM CAMPAIGN c

JOIN ORGANIZATION o ON o.ORG_ID = c.ORG_ID

LEFT JOIN DONATION d

ON d.CAMP_ID = c.CAMP_ID

AND d.DONATION_TYPE = 'campaign'

WHERE c.CAMP_IS_ACTIVE = 1

GROUP BY c.CAMP_ID

ORDER BY c.START_DATE DESC;

<?php

require 'db.php';

\$media = "uploads/campaigns/campaign_{\$camp_id}.jpg";

if (!file_exists(\$media)) {

\$media = "assets/default_campaign.jpg";

}

<?php

require 'db.php';

/\*

|--------------------------------------------------------------------------

| 1️⃣ SUMMARY STATISTICS (TOP OF PAGE)

|--------------------------------------------------------------------------

\*/

/\* Total active campaigns \*/

\$total_active = \$pdo->query("

SELECT COUNT(\*)

FROM CAMPAIGN

WHERE CAMP_IS_ACTIVE = 1

")->fetchColumn();

/\* Total amount raised (campaign donations only) \*/

\$total_raised = \$pdo->query("

SELECT IFNULL(SUM(DONATION_AMOUNT), 0)

FROM DONATION

WHERE DONATION_TYPE = 'campaign'

")->fetchColumn();

/\* Total unique donors \*/

\$total_donors = \$pdo->query("

SELECT COUNT(DISTINCT DONOR_ID)

FROM DONATION

WHERE DONATION_TYPE = 'campaign'

")->fetchColumn();

/\* Average progress percentage \*/

\$avg_progress = \$pdo->query("

SELECT ROUND(AVG(progress), 0)

FROM (

SELECT

IFNULL(SUM(d.DONATION_AMOUNT),0) / c.TARGET_AMOUNT \* 100 AS progress

FROM CAMPAIGN c

LEFT JOIN DONATION d

ON d.DONATION_TYPE = 'campaign'

AND d.DONATION_ID IN (

SELECT DONATION_ID

FROM DONATION

)

WHERE c.CAMP_IS_ACTIVE = 1

GROUP BY c.CAMP_ID

) t

")->fetchColumn();

/\*

|--------------------------------------------------------------------------

| 2️⃣ CAMPAIGN CARDS DATA

|--------------------------------------------------------------------------

\*/

/\* Sorting: newest or oldest \*/

\$sortOrder = (\$\_GET\['sort'\] ?? 'new') === 'old' ? 'ASC' : 'DESC';

\$stmt = \$pdo->prepare("

SELECT

c.CAMP_ID,

c.CAMP_TITLE,

LEFT(c.CAMP_DESCRIPTION, 120) AS short_description,

DATE_FORMAT(c.END_DATE, '%b %d, %Y') AS end_date,

c.NUM_PEOPLE,

c.TARGET_AMOUNT,

o.ORG_NAME,

IFNULL(SUM(d.DONATION_AMOUNT), 0) AS collected_amount,

ROUND(

IFNULL(SUM(d.DONATION_AMOUNT), 0) / c.TARGET_AMOUNT \* 100,

0

) AS progress_percentage

FROM CAMPAIGN c

JOIN ORGANIZATION o

ON o.ORG_ID = c.ORG_ID

LEFT JOIN DONATION d

ON d.DONATION_TYPE = 'campaign'

AND d.DONATION_ID IN (

SELECT DONATION_ID FROM DONATION

)

WHERE c.CAMP_IS_ACTIVE = 1

GROUP BY c.CAMP_ID

ORDER BY c.START_DATE \$sortOrder

");

\$stmt->execute();

\$campaigns_raw = \$stmt->fetchAll();

/\*

|--------------------------------------------------------------------------

| 3️⃣ ATTACH MEDIA PATH (FILESYSTEM, NO DATABASE)

|--------------------------------------------------------------------------

\*/

\$campaigns = \[\];

foreach (\$campaigns_raw as \$row) {

\$mediaPath = "uploads/campaigns/campaign_" . \$row\['CAMP_ID'\] . ".jpg";

if (!file_exists(\$mediaPath)) {

\$mediaPath = "assets/default_campaign.jpg";

}

\$row\['media_path'\] = \$mediaPath;

\$campaigns\[\] = \$row;

}

/\*

|--------------------------------------------------------------------------

| 4️⃣ SEND RESPONSE TO FRONTEND

|--------------------------------------------------------------------------

\*/

header('Content-Type: application/json');

echo json_encode(\[

'stats' => \[

'active_campaigns' => (int)\$total_active,

'total_raised' => (float)\$total_raised,

'total_donors' => (int)\$total_donors,

'avg_progress' => (int)\$avg_progress

\],

'campaigns' => \$campaigns

\]);

create_campaign.php

<?php

session_start();

require 'db.php';

try {

\$pdo->beginTransaction();

// =========================

// 1️⃣ Validate input

// =========================

\$org_name = trim(\$\_POST\['org_name'\] ?? '');

\$org_type = trim(\$\_POST\['org_type'\] ?? '');

\$org_no = trim(\$\_POST\['org_no'\] ?? '');

\$camp_title = trim(\$\_POST\['camp_title'\] ?? '');

\$camp_description = trim(\$\_POST\['camp_description'\] ?? '');

\$target_amount = floatval(\$\_POST\['target_amount'\] ?? 0);

\$num_people = intval(\$\_POST\['num_people'\] ?? 0);

\$start_date = \$\_POST\['start_date'\] ?? null;

\$end_date = \$\_POST\['end_date'\] ?? null;

if (

!\$org_name || !\$org_type || !\$org_no ||

!\$camp_title || !\$camp_description ||

!\$start_date || !\$end_date ||

\$target_amount <= 0 || \$num_people <= 0

) {

throw new Exception("Invalid input.");

}

// =========================

// 2️⃣ Check if organization exists

// =========================

\$stmt = \$pdo->prepare("

SELECT ORG_ID

FROM ORGANIZATION

WHERE ORG_NO = ? AND ORG_TYPE = ? AND ORG_IS_ACTIVE = 1

");

\$stmt->execute(\[\$org_no, \$org_type\]);

\$org = \$stmt->fetch(PDO::FETCH_ASSOC);

if (!\$org) {

throw new Exception("Organization not registered.");

}

\$org_id = \$org\['ORG_ID'\];

// =========================

// 3️⃣ Insert campaign

// =========================

\$stmt = \$pdo->prepare("

INSERT INTO CAMPAIGN (

CAMP_TITLE, CAMP_DESCRIPTION, NUM_PEOPLE, TARGET_AMOUNT,

START_DATE, END_DATE, CAMP_IS_ACTIVE, ORG_ID

) VALUES (?,?,?,?,?,?,1,?)

");

\$stmt->execute(\[

\$camp_title,

\$camp_description,

\$num_people,

\$target_amount,

\$start_date,

\$end_date,

\$org_id

\]);

\$camp_id = \$pdo->lastInsertId();

// =========================

// 4️⃣ Optional file upload

// =========================

if (!empty(\$\_FILES\['campaign_media'\]\['name'\])) {

\$uploadDir = 'uploads/campaigns/';

if (!is_dir(\$uploadDir)) mkdir(\$uploadDir, 0755, true);

\$ext = pathinfo(\$\_FILES\['campaign_media'\]\['name'\], PATHINFO_EXTENSION);

\$filePath = \$uploadDir . 'campaign_' . \$camp_id . '.' . \$ext;

if (!move_uploaded_file(\$\_FILES\['campaign_media'\]\['tmp_name'\], \$filePath)) {

throw new Exception("Failed to upload campaign file.");

}

// Optional: store in DB if you have a CAMPAIGN_FILE table

\$stmt = \$pdo->prepare("

INSERT INTO CAMPAIGN_FILE (CAMP_ID, CAMP_FILE_PATH)

VALUES (?,?)

");

\$stmt->execute(\[\$camp_id, \$filePath\]);

}

\$pdo->commit();

echo json_encode(\["status"=>"success","camp_id"=>\$camp_id\]);

} catch (Exception \$e) {

\$pdo->rollBack();

http_response_code(500);

echo json_encode(\["status"=>"error","message"=>\$e->getMessage()\]);

}

upload_campaign_file.php

**Example folder**

/uploads/campaigns/12/

proposal.pdf

report.jpg

No DB row. Just filesystem.

## **4️⃣ How managers upload files (no DB storage)**

### **upload_campaign_file.php**

<?php

require '../db.php';

\$camp_id = isset(\$\_POST\['camp_id'\]) ? intval(\$\_POST\['camp_id'\]) : 0;

if (\$camp_id <= 0) {

exit(json_encode(\['error' => 'Invalid campaign'\]));

}

if (!isset(\$\_FILES\['file'\])) {

exit(json_encode(\['error' => 'No file uploaded'\]));

}

// Folder per campaign

\$uploadDir = "../../uploads/campaigns/\$camp_id/";

if (!is_dir(\$uploadDir)) {

mkdir(\$uploadDir, 0755, true);

}

\$fileName = basename(\$\_FILES\['file'\]\['name'\]);

\$targetPath = \$uploadDir . \$fileName;

if (move_uploaded_file(\$\_FILES\['file'\]\['tmp_name'\], \$targetPath)) {

echo json_encode(\[

'success' => true,

'message' => 'File uploaded successfully'

\]);

} else {

echo json_encode(\[

'error' => 'Upload failed'

\]);

}

delete_cam.php

<?php

session_start();

require 'db.php';

\$camp_id = intval(\$\_POST\['camp_id'\] ?? 0);

if (\$camp_id <= 0) exit("Invalid campaign.");

\$stmt = \$pdo->prepare("

UPDATE CAMPAIGN

SET CAMP_IS_ACTIVE = 0

WHERE CAMP_ID = ?

");

\$stmt->execute(\[\$camp_id\]);

echo "Campaign removed.";

update_camp.php

### **CAMPAIGN_AUDIT (for triggers)**

CREATE TABLE CAMPAIGN_AUDIT (

AUDIT_ID INT AUTO_INCREMENT PRIMARY KEY,

CAMP_ID INT,

ACTION_TYPE ENUM('UPDATE','DELETE'),

UPDATED_BY VARCHAR(100),

ACTION_DATE TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

OLD_TITLE VARCHAR(255),

OLD_TARGET_AMOUNT DECIMAL(10,2),

OLD_END_DATE DATE

);

<?php

session_start();

require 'db.php';

\$camp_id = intval(\$\_POST\['camp_id'\] ?? 0);

\$camp_title = trim(\$\_POST\['camp_title'\] ?? '');

\$camp_description = trim(\$\_POST\['camp_description'\] ?? '');

\$target_amount = floatval(\$\_POST\['target_amount'\] ?? 0);

\$num_people = intval(\$\_POST\['num_people'\] ?? 0);

\$end_date = \$\_POST\['end_date'\] ?? null;

if (\$camp_id <= 0) exit("Invalid campaign.");

\$stmt = \$pdo->prepare("

UPDATE CAMPAIGN

SET

CAMP_TITLE = ?,

CAMP_DESCRIPTION = ?,

TARGET_AMOUNT = ?,

NUM_PEOPLE = ?,

END_DATE = ?

WHERE CAMP_ID = ?

");

\$stmt->execute(\[

\$camp_title,

\$camp_description,

\$target_amount,

\$num_people,

\$end_date,

\$camp_id

\]);

echo "Campaign updated successfully.";

admin login and out

<?php

session_start();

// Hardcoded admin credentials (3 admins)

\$admins = \[

'admin1' => password_hash('Password123', PASSWORD_DEFAULT),

'admin2' => password_hash('Secure456', PASSWORD_DEFAULT),

'admin3' => password_hash('Admin789', PASSWORD_DEFAULT)

\];

\$adminInput = \$\_POST\['admin_id'\] ?? '';

\$passwordInput = \$\_POST\['password'\] ?? '';

if (!\$adminInput || !\$passwordInput) {

exit("Admin ID/Username and password are required.");

}

// Check if admin exists

if (!isset(\$admins\[\$adminInput\])) {

exit("Admin not found.");

}

// Verify password

if (!password_verify(\$passwordInput, \$admins\[\$adminInput\])) {

exit("Incorrect password.");

}

// Login successful

\$\_SESSION\['admin_id'\] = \$adminInput;

\$\_SESSION\['admin_logged_in'\] = true;

echo "Admin login successful!";

<?php

session_start();

session_destroy(); // Clear all session data

echo "Admin logged out successfully!";

admin_update_case.php

<?php

session_start();

require 'db.php'; // your PDO connection

if (!isset(\$\_SESSION\['admin_logged_in'\])) {

exit("Admin login required.");

}

\$adminId = \$\_SESSION\['admin_id'\]; // who is updating

\$caseId = \$\_POST\['case_id'\] ?? null;

\$newStatus = \$\_POST\['case_status'\] ?? null;

\$newUrgency = \$\_POST\['case_urgency'\] ?? null;

if (!\$caseId) exit("Case ID is required.");

// Fetch current case

\$stmt = \$pdo->prepare("SELECT CASE_STATUS, CASE_URGENCY FROM MEDICAL_CASE WHERE CASE_ID=?");

\$stmt->execute(\[\$caseId\]);

\$case = \$stmt->fetch(PDO::FETCH_ASSOC);

if (!\$case) exit("Case not found.");

// Allowed enums

\$allowedStatus = \['pending','approved','rejected','completed'\];

\$allowedUrgency = \['low','medium','urgent'\];

// Validate inputs

if (\$newStatus && !in_array(\$newStatus, \$allowedStatus)) exit("Invalid status.");

if (\$newUrgency && !in_array(\$newUrgency, \$allowedUrgency)) exit("Invalid urgency.");

try {

\$pdo->beginTransaction();

\$updateFields = \[\];

\$updateValues = \[\];

// CASE_STATUS

if (\$newStatus && \$newStatus !== \$case\['CASE_STATUS'\]) {

\$updateFields\[\] = "CASE_STATUS=?";

\$updateValues\[\] = \$newStatus;

// Log in history

\$stmtHistory = \$pdo->prepare("

INSERT INTO MED_CASE_HISTORY (FIELD_UPDATED, OLD_VALUE, NEW_VALUE, HIS_UPDATED_BY, CASE_ID)

VALUES (?, ?, ?, ?, ?)

");

\$stmtHistory->execute(\['CASE_STATUS', \$case\['CASE_STATUS'\], \$newStatus, \$adminId, \$caseId\]);

}

// CASE_URGENCY

if (\$newUrgency && \$newUrgency !== \$case\['CASE_URGENCY'\]) {

\$updateFields\[\] = "CASE_URGENCY=?";

\$updateValues\[\] = \$newUrgency;

// Log in history

\$stmtHistory = \$pdo->prepare("

INSERT INTO MED_CASE_HISTORY (FIELD_UPDATED, OLD_VALUE, NEW_VALUE, HIS_UPDATED_BY, CASE_ID)

VALUES (?, ?, ?, ?, ?)

");

\$stmtHistory->execute(\['CASE_URGENCY', \$case\['CASE_URGENCY'\], \$newUrgency, \$adminId, \$caseId\]);

}

if (!empty(\$updateFields)) {

\$updateValues\[\] = \$caseId;

\$sql = "UPDATE MEDICAL_CASE SET " . implode(',', \$updateFields) . " WHERE CASE_ID=?";

\$stmtUpdate = \$pdo->prepare(\$sql);

\$stmtUpdate->execute(\$updateValues);

}

\$pdo->commit();

echo "Case updated successfully.";

} catch (Exception \$e) {

\$pdo->rollBack();

http_response_code(500);

echo "Error: " . \$e->getMessage();

}

about admin dashboard

Perfect - thanks for sharing the full schema! With all of this, we can think like an **admin who wants insights about the system**. I'll break it down by **module/domain** and suggest as many useful questions/metrics an admin might want to answer.

## **1️⃣ Organization & Campaigns**

**Admin questions:**

- How many organizations are active/inactive?
- Number of campaigns per organization.
- Total target amount vs total collected amount per campaign.
- Campaign success rate (completed vs pending/failed).
- Average number of donors per campaign.
- Most successful campaigns by amount raised.
- Upcoming campaign events and attendance.
- Breakdown of campaigns by type (medical, fundraising, awareness).

**SQL hints:**

- COUNT(\*), SUM(TARGET_AMOUNT), SUM(DONATION_AMOUNT)
- JOIN CAMPAIGN → CAMPAIGN_DONATION → DONOR for per-campaign donor counts
- GROUP BY ORG_ID to see per-organization stats

## **2️⃣ Donors & Donations**

**Admin questions:**

- Total number of donors (unique vs total donations).
- Total donation amount, per type (case, campaign, general).
- Donations by anonymous vs public donors.
- Top donors (by total contribution).
- Number of donors per campaign or case.
- Average donation amount.
- Donation trends over time (daily, monthly, yearly).

**SQL hints:**

- SUM(DONATION_AMOUNT), COUNT(DISTINCT DONOR_ID)
- GROUP BY DONATION_TYPE, IS_ANONYMOUS, CASE_ID, CAMP_ID
- Use DATE(DONATION_DATE) or MONTH(DONATION_DATE) for trends

## **3️⃣ Medical Providers & Services**

**Admin questions:**

- Number of active/inactive medical providers.
- Total number of provider donations (services) and total value.
- Services per provider and type (treatment, medication).
- Number of cases assigned per provider.
- Average time to complete a case (pending → completed).
- Top-performing providers (most cases or highest donation value).

**SQL hints:**

- JOIN CASE_PROVIDER → MEDICAL_CASE for assigned cases
- SUM(VALUE) in PROVIDER_DONATION for total contribution value

## **4️⃣ Patients & Medical Cases**

**Admin questions:**

- Total number of patients.
- Number of cases per patient.
- Cases by status (pending, approved, rejected, completed).
- Urgency distribution (low, medium, urgent).
- Total amount required vs collected for all cases.
- Average case funding progress (% collected / required).
- Cases by type (Treatment, Medication).
- Trend of new cases created over time.

**SQL hints:**

- SUM(CASE_REQ_AMOUNT), SUM(CASE_COLL_AMOUNT)
- GROUP BY CASE_STATUS or CASE_TYPE
- AVG(CASE_COLL_AMOUNT / CASE_REQ_AMOUNT \* 100) for funding progress

## **5️⃣ Medical Files & History**

**Admin questions:**

- Number of files uploaded per case.
- Breakdown of files by type (image vs video).
- Case status changes history (track workflow).
- Identify cases with frequent updates or delayed progress.
- Admin who updates cases most frequently.

**SQL hints:**

- COUNT(FILE_ID), GROUP BY FILE_TYPE
- JOIN MED_CASE_HISTORY → MEDICAL_CASE for status updates

## **6️⃣ Campaign Events**

**Admin questions:**

- Upcoming events (title, date, location).
- Events per campaign.
- Attendance or engagement (if tracked via donors).
- Number of events created by each admin.

## **7️⃣ Overall KPIs for Admin Dashboard**

**Key metrics an admin might want in one dashboard:**

-  Total donors (unique)
-  Total donations amount (all time)
-  Total donations by type (case, campaign, general)
-  Total anonymous donations
-  Total active campaigns
-  Total target amount vs collected amount
-  Number of patients, number of medical cases
-  Cases by status & urgency
-  Active medical providers
- Total provider donations by value
- Top donors (by amount)
- Top campaigns (by raised amount)
- Pending/assigned/completed cases per provider
- Cases needing attention (urgent & underfunded)
- Donation trends over time (month/year)

If you want, I can **write a full list of SQL queries** that produces **all these admin metrics** from your schema - basically a **ready-to-use admin dashboard dataset**.

Do you want me to do that next?