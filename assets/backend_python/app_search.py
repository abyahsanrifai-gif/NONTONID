from flask import Flask, request, jsonify
import requests

app = Flask(__name__)

TMDB_API_KEY = "513437774c33c7db22d40594928b9da6" 

@app.route('/autocomplete', methods=['GET'])
def autocomplete():
    keyword = request.args.get('keyword', '')
    
    if not keyword:
        return jsonify([])

    tmdb_url = f"https://api.themoviedb.org/3/search/movie?api_key={TMDB_API_KEY}&query={keyword}&language=id-ID&page=1"
    
    try:
        response = requests.get(tmdb_url, timeout=5)
        data = response.json()
        
        results = []
        if 'results' in data:
            for movie in data['results'][:6]:
                results.append({
                    'movie_title': movie['title'] 
                })
        
        return jsonify(results)
        
    except Exception as e:
        print("Eror saat mengambil data TMDB:", e)
        return jsonify([])

if __name__ == '__main__':
    app.run(host='127.0.0.1', port=5001, debug=False)