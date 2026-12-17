
from flask import Flask, request, jsonify
from flask_cors import CORS

from translator import translate

app = Flask(__name__)
CORS(app)

@app.route("/translate", methods=["POST"])
def translate_text():
    data = request.get_json()

    if not data or "text" not in data:
        return jsonify({
            "error": "Teks tidak boleh kosong"
        }), 400

    hasil = translate(data["text"])

    return jsonify({
        "hasil": hasil
    })

if __name__ == "__main__":
    print("API Translator berjalan...")
    app.run(host="127.0.0.1", port=5001, debug=False)
