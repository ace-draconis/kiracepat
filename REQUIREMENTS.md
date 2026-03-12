# 📘 KIRA CEPAT QUIZ GENERATOR — REQUIREMENTS SPEC

## 1. 🎯 Objective

Build an educational quiz app that auto-generates arithmetic questions based on the **Kira Cepat** mental math method using two categories:

- **Kawan Kecil**
- **Kawan Besar**

The app must **strictly follow all formula rules** for generating valid practice questions.

---

## 2. 🧮 FORMULA DEFINITIONS

### 2.1 KAWAN KECIL

#### ➕ PLUS FORMULA
| Digit | Transformation |
|-------|----------------|
| +4    | -1 +5          |
| +3    | -2 +5          |
| +2    | -3 +5          |
| +1    | -4 +5          |

#### ➖ MINUS FORMULA
| Digit | Transformation |
|-------|----------------|
| -4    | +1 -5          |
| -3    | +2 -5          |
| -2    | +3 -5          |
| -1    | +4 -5          |

### 2.2 KAWAN BESAR

#### ➕ PLUS FORMULA
| Digit | Transformation |
|-------|----------------|
| +9    | -1 +10         |
| +8    | -2 +10         |
| +7    | -3 +10         |
| +6    | -4 +10         |
| +5    | -5 +10         |
| +4    | -6 +10         |
| +3    | -7 +10         |
| +2    | -8 +10         |
| +1    | -9 +10         |

#### ➖ MINUS FORMULA
| Digit | Transformation |
|-------|----------------|
| -1    | -10 +9         |
| -2    | -10 +8         |
| -3    | -10 +7         |
| -4    | -10 +6         |
| -5    | -10 +5         |
| -6    | -10 +4         |
| -7    | -10 +3         |
| -8    | -10 +2         |
| -9    | -10 +1         |

---

## 3. 🧠 QUESTION GENERATION RULES

### 3.1 General Rules (ALL QUESTIONS)

Each generated question MUST:

- Use only `+` and `-` operators
- Have total result between **0 and 99**
- Have **3–4 operations** (based on difficulty)
- Be formatted as:
  ```
  47 + 28 - 16 + 5 = __
  63 - 12 + 19 - 8 = __
  ```
- No answers displayed in quiz mode

### 3.2 Difficulty Levels

| Difficulty | Operation Levels |
|------------|------------------|
| Easy       | 2 levels         |
| Medium     | 3 levels         |
| Hard       | 4 levels         |

### 3.3 KAWAN BESAR – PLUS PAGE RULES

For a selected formula digit (example: **+8**):

**Must include:**
- At least **ONE** number ending with digit **8**
- Examples: 8, 18, 28, 38...

**Forced number must:**
- Use **PLUS operation only**

**Example valid:**
```
34 + 28 - 15 + 6
```

**NOT allowed:**
- Using that digit with minus
  ```
  ❌ 34 - 28 + 15
  ```

**Also NOT allowed:**
- Including minus version of same digit
- If **+8** page → DO NOT include **-8, -18, -28**

### 3.4 KAWAN BESAR – MINUS PAGE RULES

For a selected formula digit (example: **-2**):

**Must include:**
- At least **ONE** number ending with digit **2**
- Examples: 2, 12, 22, 32...

**Forced number must:**
- Use **MINUS operation only**

**Example valid:**
```
65 - 22 + 14 - 6
```

**NOT allowed:**
```
❌ 65 + 22 - 14
```

**Also NOT allowed:**
- If **-2** page → DO NOT include **+2, +12, +22**

---

## 4. 🧩 QUIZ STRUCTURE

Each quiz:
- Contains **10 questions**
- Questions displayed **one-by-one**
- User must answer before proceeding

---

## 5. 🎮 USER OPTIONS (QUIZ SETUP)

User must be able to choose:

### 5.1 Category
- Kawan Kecil
- Kawan Besar

### 5.2 Formula Type
- Plus formula
- Minus formula

### 5.3 Specific Digit
Example: **+8**, **-3**, **+4** etc.

### 5.4 Difficulty
- Easy (2 operations)
- Medium (3 operations)
- Hard (4 operations)
- Extreme (5 operations)

### 5.5 Answer Mode
- Objective (MCQ)
- Subjective (input answer)
- Mixed

### 5.6 Timer
- With timer (2 minutes per question)
- Without timer

---

## 6. 🧾 SCORING SYSTEM

At end of quiz:

**Display:**
- Score: **8 / 10**
- Percentage
- each question have a score of 1000 point.
- for timed question, provide score based on how fast from 1000 per question, the fastest wil have more score.

**Star rating:**
- ⭐⭐⭐⭐⭐ = 90–100%
- ⭐⭐⭐⭐ = 80–89%
- ⭐⭐⭐ = 60–79%
- ⭐⭐ = 40–59%
- ⭐ = below 40%

---

## 7. 📊 HISTORY TRACKING

System must store:

**For each quiz attempt:**
- Date/time
- Category
- Formula type
- Digit practiced
- Difficulty
- Score
- Time taken

**User must be able to:**
- View history list
- Tap and review previous quizzes
- Retry same quiz

---

## 8. 🔁 RETAKE FEATURE

User can:
- Redo same quiz (same config)
- Regenerate new questions with same settings

---

## 9. 🖥️ UI REQUIREMENTS

### Design Style:
- Clean, minimal
- Kid-friendly
- Large readable font

### Recommended font styles:
- Rounded sans-serif
- Large number display
- High contrast colors

### Pages:

**Home Page**
- Start New Quiz
- History
- Continue/Redo Quiz

**Quiz Setup Wizard**
- Step-by-step selection

**Quiz Page**
- One question at a time
- Timer (optional)
- Progress indicator (Question 3/10)

**Result Page**
- Score
- Stars
- Retry button
- Home button

**History Page**
- List of past results
- Filter by category/difficulty

---

## 10. 🧠 GENERATION ALGORITHM (LOGIC FLOW)

### Step-by-step:

1. User selects settings
2. System selects formula rules
3. Generate numbers list
4. Insert forced number based on digit rule
5. Assign `+` or `-` operators respecting rules
6. **Validate:**
   - Contains required digit number
   - No forbidden digit version
   - Total between 0–99
   - Correct number of operations
7. If invalid → regenerate
8. Repeat until 10 valid questions created

---

## 11. 🔐 VALIDATION RULE ENGINE

The generator must include validation checks:

- ✔ contains required forced digit
- ✔ correct operator for forced digit
- ✔ no forbidden opposite digit
- ✔ total result range valid
- ✔ operation count valid

---



## 13. 🚀 EXTENSION IDEAS (FUTURE)

- Leaderboard for kids
- Parent dashboard
- Progress analytics charts
- Voice reading mode for questions
- Reward badges 🎖️

---

