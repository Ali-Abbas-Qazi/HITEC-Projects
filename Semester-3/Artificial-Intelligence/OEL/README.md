# AI Open-Ended Lab (OEL)

**Course:** Artificial Intelligence Lab (CS-312), Semester 3 (Fall 2025) · **Language:** Python 3

Three open-ended tasks where we chose our own design. Two of them are in the first notebook and one is in the second.

## Task 1: Adaptive search agent

`OEL_Task01_02_Search_Agent_and_Expert_System.ipynb`

An agent has to get from (0, 0) to (5, 5) on a 6x6 grid where about 20% of the cells are walls. The environment changes while it moves: walls appear and disappear, so the path it planned can break halfway. When that happens the agent replans from where it stands using breadth-first search.

Across 50 random scenarios it reached the goal 39 times (78%), with an average path length of 4.5 moves. The failures were mostly grids where no path existed from the start.

## Task 2: Expert system for cyber threat diagnosis

Same notebook. A rule-based expert system that diagnoses an attack from yes/no observations, such as high traffic with no user activity, or many ports accessed in an unusual pattern. It knows five attacks: DDoS, port scan, malware infection, brute force and data breach. It prints a reasoning trace showing which conditions matched each rule, so you can see why it reached its answer.

## Task 3: Hybrid model for student performance

`OEL_Task03_Student_Performance_Prediction.ipynb`

Predicts a student's final grade (G3) from the UCI Student Performance dataset (`student-por.csv`, not included here). A Random Forest first ranks the features and the top 10 are kept. Then Decision Tree, linear SVR, Naive Bayes and MLP models are trained on those 10 features.

The hybrid model adds the Random Forest's prediction as an extra input feature for an MLP, a simple form of stacking. All models are compared on MAE and R².

## Run

```bash
pip install pandas numpy scikit-learn matplotlib seaborn
jupyter notebook
```

For Task 3, download `student-por.csv` from the UCI Machine Learning Repository and put it next to the notebook.
