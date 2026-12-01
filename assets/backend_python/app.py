import pymysql  
import pandas as pd
# 1. Tambahkan "redirect" di baris import flask
from flask import Flask, request, jsonify, redirect
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

KAMUS_EMOSI = {
    'senang': ['seru', 'keren', 'bagus', 'mantap', 'gokil', 'lucu', 'suka', 'puas', 'rekomendasi', 'top', 'asik', 'anjay', 'gg'],
    'sedih': ['sedih', 'terharu', 'nangis', 'sad', 'kecewa', 'air mata', 'jelek', 'bosan', 'gagal', 'buruk', 'kurang'],
    'tegang': ['tegang', 'serem', 'takut', 'kaget', 'merinding', 'horror', 'action', 'epic', 'dahsyat', 'shock', 'ngeri'],
}

# ==========================================
# 👑 RUTE PENYELAMAT LANGGANAN (REDIRECT KE PHP)
# ==========================================
@app.route('/langganan', methods=['GET'])
def langganan_redirect():
    # Ambil movie_id dari URL (kalau nanti mau dipakai)
    movie_id = request.args.get('movie_id', default='')
    
    # Alihkan langsung ke halaman PHP di Apache
    # Sesuai nama folder project lu: nontonid
    return redirect(f"http://localhost/nontonid/langganan.php?movie_id={movie_id}")


@app.route('/analyze_emotion', methods=['GET'])
def analyze_emotion():
    movie_id_sekarang = request.args.get('id', type=int)
    if not movie_id_sekarang:
        return jsonify({'status': 'empty', 'data': {}})

    try:
        koneksi = pymysql.connect(
            host="127.0.0.1",  
            user="root",
            password="",
            database="db_nontonid"
        )
        query = f"SELECT comment_text FROM comments WHERE movie_id = {movie_id_sekarang}"
        df = pd.read_sql(query, koneksi)
        koneksi.close()

        if df.empty:
            return jsonify({'status': 'no_comments', 'data': {}})

        skor = {'Senang': 0, 'Sedih': 0, 'Tegang': 0, 'Netral': 0}
        
        for text in df['comment_text']:
            text_lower = str(text).lower()
            dapat_emosi = False
            
            for kata in KAMUS_EMOSI['senang']:
                if kata in text_lower:
                    skor['Senang'] += 1
                    dapat_emosi = True
            for kata in KAMUS_EMOSI['sedih']:
                if kata in text_lower:
                    skor['Sedih'] += 1
                    dapat_emosi = True
            for kata in KAMUS_EMOSI['tegang']:
                if kata in text_lower:
                    skor['Tegang'] += 1
                    dapat_emosi = True
                    
            if not dapat_emosi:
                skor['Netral'] += 1

        total_skor = sum(skor.values())
        persentase = {k: round((v / total_skor) * 100) for k, v in skor.items()}

        return jsonify({'status': 'success', 'data': persentase})

    except Exception as e:
        return jsonify({'status': 'error', 'message': str(e)})

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)