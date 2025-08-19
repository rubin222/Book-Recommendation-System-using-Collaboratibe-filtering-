from flask import Flask, render_template, request
import pickle
import numpy as np

app = Flask(__name__)

popular_df = pickle.load(open('popular.pkl', 'rb'))
pt = pickle.load(open('pt.pkl', 'rb'))
books = pickle.load(open('books.pkl', 'rb'))
similarity_scores = pickle.load(open('similarity_scores.pkl', 'rb'))

@app.route('/')
def index():
    data = zip(
        popular_df['Book-Title'].values,
        popular_df['Book-Author'].values,
        popular_df['Image-URL-M'].values,
        popular_df['num_ratings'].values,
        popular_df['avg_rating'].values
    )
    return render_template("rubin.html", data=data)

@app.route('/recommend')
def recommend_ui():
    return render_template('recommend.html', recommendations=None)

@app.route('/recommend_books', methods=['POST'])
def recommend():
    user_input = request.form.get('user_input')
    if user_input not in pt.index:
        # If book not found, send message or empty recommendations
        return render_template('recommend.html', recommendations=None, message="Book not found in database.")

    index = np.where(pt.index == user_input)[0][0]
    similar_items = sorted(list(enumerate(similarity_scores[index])), key=lambda x: x[1], reverse=True)[1:6]

    data = []
    for i in similar_items:
        temp_df = books[books['Book-Title'] == pt.index[i[0]]].drop_duplicates('Book-Title')
        item = {
            'name': temp_df['Book-Title'].values[0],
            'auth': temp_df['Book-Author'].values[0],
            'img': temp_df['Image-URL-M'].values[0]
        }
        data.append(item)

    return render_template('recommend.html', recommendations=data, message=None)

if __name__ == '__main__':
    app.run(debug=True)
