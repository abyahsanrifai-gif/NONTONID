from flask import Flask, request, jsonify
from flask_cors import CORS
import requests

app = Flask(__name__)
CORS(app)

TMDB_API_KEY = "513437774c33c7db22d40594928b9da6" 

GENRE_MAP = {
    "Action": 28, "Animation": 16, "Drama": 18, "Fantasy": 14,
    "Horror": 27, "Comedy": 35, "Romance": 10749, "Sci-Fi": 878
}

@app.route('/api/movies', methods=['GET'])
def get_movies():
    genre_name = request.args.get('genre')
    country = request.args.get('country')
    year = request.args.get('year')
    sort_by = request.args.get('sort', 'popular')

    tmdb_url = f"https://api.themoviedb.org/3/discover/movie?api_key={TMDB_API_KEY}&language=id-ID&page=1"

    if genre_name and genre_name in GENRE_MAP:
        tmdb_url += f"&with_genres={GENRE_MAP[genre_name]}"

    if country:
        tmdb_url += f"&with_origin_country={country}"

    if year:
        tmdb_url += f"&primary_release_year={year}"

    if sort_by == 'rating':
        tmdb_url += "&sort_by=vote_average.desc&vote_count.gte=200"
    elif sort_by == 'release' or sort_by == 'newest':
        tmdb_url += "&sort_by=primary_release_date.desc"
    else:
        tmdb_url += "&sort_by=popularity.desc"

    try:
        response = requests.get(tmdb_url, timeout=5)
        data = response.json()
        
        movies_output = []
        if 'results' in data:
            for movie in data['results']:
                poster_path = movie.get('poster_path')
                full_poster_url = f"https://image.tmdb.org/t/p/w500{poster_path}" if poster_path else "assets/img/no-poster.jpg"
                
                movies_output.append({
                    'id': movie.get('id'),
                    'movie_title': movie.get('title', 'No Title'),
                    'poster_path': full_poster_url,
                    'rating': round(movie.get('vote_average', 0.0), 1)
                })
                
        return jsonify(movies_output)
    except Exception as e:
        print("Error discover TMDB:", e)
        return jsonify([])

@app.route('/api/recommend', methods=['GET'])
def get_recommendations():
    movie_id = request.args.get('movie_id')
    
    if not movie_id:
        return jsonify({"results": []})
        
    tmdb_url = f"https://api.themoviedb.org/3/movie/{movie_id}/similar?api_key={TMDB_API_KEY}&language=id-ID&page=1"
    
    try:
        response = requests.get(tmdb_url, timeout=5)
        if response.status_code == 200:
            data = response.json()
            return jsonify({"results": data.get("results", [])})
        else:
            return jsonify({"results": []})
    except Exception as e:
        print("Error similar TMDB:", e)
        return jsonify({"results": []})


if __name__ == '__main__':
    app.run(host='127.0.0.1', port=5002, debug=True)