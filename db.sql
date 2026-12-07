CREATE TABLE student
(
    ID VARCHAR2(8) PRIMARY KEY,
    Name VARCHAR2(50),
    Gender VARCHAR2(2),
    Dept VARCHAR2(5),
    CGPA NUMBER(4,2)
);

ALTER TABLE student
ADD Country VARCHAR2(50);

CREATE OR REPLACE PROCEDURE insert_sp
(
    p_ID IN VARCHAR2,
    p_Name IN VARCHAR2,
    p_Gender IN VARCHAR2,
    p_Country IN VARCHAR2,
    p_Dept IN VARCHAR2,
    p_CGPA IN NUMBER
)
AS
BEGIN
    INSERT INTO student(ID, Name, Gender, Country, Dept, CGPA)
    VALUES(p_ID, p_Name, p_Gender, p_Country, p_Dept, p_CGPA);
    IF SQL%ROWCOUNT > 0 THEN
        DBMS_OUTPUT.PUT_LINE('Data successfully inserted');
    END IF;
END;
/

CREATE OR REPLACE PROCEDURE delete_sp
(
    p_ID IN VARCHAR2
)
AS
BEGIN
    DELETE FROM student
    WHERE ID = p_ID;
    IF SQL%ROWCOUNT > 0 THEN
        DBMS_OUTPUT.PUT_LINE('Data successfully deleted');
    ELSE
        DBMS_OUTPUT.PUT_LINE('ID not found!');
    END IF;
END;
/

CREATE OR REPLACE PROCEDURE update_sp
(
    p_ID IN VARCHAR2,
    p_Name IN VARCHAR2,
    p_Gender IN VARCHAR2,
    p_Country IN VARCHAR2,
    p_Dept IN VARCHAR2,
    p_CGPA IN NUMBER
)
AS
BEGIN
    UPDATE student
    SET Name = p_Name,
        Dept = p_Dept,
        Gender = p_Gender,
        Country = p_Country,
        CGPA = p_CGPA
    WHERE ID = p_ID;
    IF SQL%ROWCOUNT > 0 THEN    
        DBMS_OUTPUT.PUT_LINE('Successfully Updated');
    ELSE
        DBMS_OUTPUT.PUT_LINE('ID not found!');
    END IF;
END;
/

SELECT ID, Name, Country
FROM student;