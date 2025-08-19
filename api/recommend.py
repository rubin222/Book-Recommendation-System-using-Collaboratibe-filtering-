import pandas as pd
from sklearn.metrics.pairwise import cosine_similarity
from scipy.sparse import csr_matrix
import numpy as np

# Load the datasets
users = pd.read_csv('Users.csv')
ratings = pd.read_csv('Ratings.csv')
books = pd.read_csv('Books.csv')

# Merge ratings with books to get book titles
ratings_books = pd.merge(ratings, books[['ISBN', 'Book-Title']], on='ISBN')

# Filter out users and books with few ratings for performance
user_counts = ratings_books['User-ID'].value_counts()
book_counts = ratings_books['Book-Title'].value_counts()

ratings_books = ratings_books[
    (ratings_books['User-ID'].isin(user_counts[user_counts >= 5].index)) &
    (ratings_books['Book-Title'].isin(book_counts[book_counts >= 5].index))
]

# Create user-item matrix
user_item_matrix = ratings_books.pivot_table(index='User-ID', columns='Book-Title', values='Book-Rating').fillna(0)

# Convert to sparse matrix for efficiency
user_sparse_matrix = csr_matrix(user_item_matrix.values)

# Compute cosine similarity between users
user_sim_matrix = cosine_similarity(user_sparse_matrix)

# Function to get similar users
def get_similar_users(user_id, n=5):
    if user_id not in user_item_matrix.index:
        return []
    user_idx = user_item_matrix.index.tolist().index(user_id)
    similarity_scores = list(enumerate(user_sim_matrix[user_idx]))
    similarity_scores = sorted(similarity_scores, key=lambda x: x[1], reverse=True)
    similar_users_indices = [i[0] for i in similarity_scores[1:n+1]]
    return [user_item_matrix.index[i] for i in similar_users_indices]

# Recommend books for a given user based on similar users
def recommend_books(user_id, num_recommendations=5):
    if user_id not in user_item_matrix.index:
        return "User not found or too few ratings."

    similar_users = get_similar_users(user_id)
    similar_users_ratings = user_item_matrix.loc[similar_users]

    # Average ratings across similar users
    mean_ratings = similar_users_ratings.mean(axis=0)

    # Get books already rated by the user
    user_books = user_item_matrix.loc[user_id]
    books_already_rated = user_books[user_books > 0].index

    # Remove already rated books
    recommendations = mean_ratings.drop(books_already_rated)
    top_recommendations = recommendations.sort_values(ascending=False).head(num_recommendations)

    return top_recommendations

# Example: Get book recommendations for user ID 276729
recommended_books = recommend_books(276729, num_recommendations=10)
print("Recommended books:\n", recommended_books)
