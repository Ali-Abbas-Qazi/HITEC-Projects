# App Rating Prediction (AI Semester Project)

**Course:** Artificial Intelligence (CS-312), Semester 3 (Fall 2025) · **Team:** Ali Abbas Qazi (24-CyS-050) and Umme Farwa (24-CyS-063)

Can you predict a Google Play app's star rating from things you know before launch, like its category, size, price and content rating? This project tries, using the public Google Play Store dataset (10,840 apps, 10,357 after cleaning).

## Pipeline

1. **Cleaning.** Fill missing ratings with the median, turn review counts, sizes (`M`/`k`), installs (`10,000+`) and prices (`$`) into numbers, drop duplicates and columns that can't help (app name, version).
2. **Exploration.** Rating distribution histogram and a correlation heatmap.
3. **Encoding and scaling.** One-hot encoding for categories, MinMax scaling to 0 to 1.
4. **Training.** 80/20 train-test split, then Linear Regression, a Decision Tree and a Random Forest.
5. **Evaluation.** MAE, MSE and R² on the held-out test set.
6. **Deployment demo.** Feed a random unseen app into the best model and compare predicted and actual rating.

## Results

| Model | MAE | MSE | R² |
|---|---:|---:|---:|
| Random Forest | **0.312** | **0.239** | **0.041** |
| Linear Regression | 0.329 | 0.244 | 0.021 |
| Decision Tree | 0.390 | 0.393 | -0.577 |

Random Forest wins, with predictions off by about 0.31 stars on average. The low R² is the honest finding: most ratings sit between 4.0 and 4.5, and pre-launch metadata explains very little of the variation. The Decision Tree overfits badly (negative R²), which is why the ensemble does better.

## Files

| File | What it is |
|---|---|
| `AI_SemesterProject.ipynb` | Full notebook with outputs and charts |
| `Project_Report.pdf` | Written report submitted for the course |
| `googleplaystore.csv` | The dataset |

The trained `.pkl` models (around 58 MB each) aren't included. Running the notebook top to bottom recreates them.

## Run it

```bash
pip install pandas numpy matplotlib seaborn scikit-learn joblib
jupyter notebook AI_SemesterProject.ipynb
```
