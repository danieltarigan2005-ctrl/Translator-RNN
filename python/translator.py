
import os
import pickle
import numpy as np
import tensorflow as tf

from tensorflow.keras.preprocessing.sequence import pad_sequences
from tensorflow.keras.models import Model
from tensorflow.keras.layers import Input, RepeatVector, Concatenate

# =====================================
# 1. MEMUAT MODEL
# =====================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

MODEL_PATH = os.path.join(
    BASE_DIR, "model", "translator.keras"
)

TOKENIZER_PATH = os.path.join(
    BASE_DIR, "model", "tokenizer.pkl"
)

model = tf.keras.models.load_model(MODEL_PATH)

with open(TOKENIZER_PATH, "rb") as file:
    saved_data = pickle.load(file)

tokenizer = saved_data["tokenizer"]
metadata = saved_data["metadata"]

max_input_length = metadata["max_input_length"]
max_target_length = metadata["max_target_length"]

# =====================================
# 2. MENGAMBIL LAYER ASLI
# =====================================

encoder_embedding_layer = model.get_layer("encoder_embedding")
encoder_rnn_layer = model.get_layer("encoder_rnn")

decoder_embedding_layer = model.get_layer("decoder_embedding")
decoder_rnn_layer = model.get_layer("decoder_rnn")
output_layer = model.get_layer("output_layer")

# =====================================
# 3. MEMBUAT ENCODER
# =====================================

encoder_inputs = Input(
    shape=(max_input_length,),
    dtype="float32",
    name="inference_encoder_input"
)

encoder_embedding = encoder_embedding_layer(
    encoder_inputs
)

encoder_outputs = encoder_rnn_layer(
    encoder_embedding
)

# SimpleRNN return_state=True
# Output pertama = output
# Output kedua = hidden state

encoder_state = encoder_outputs[1]

encoder_model = Model(
    inputs=encoder_inputs,
    outputs=encoder_state,
    name="inference_encoder"
)

# =====================================
# 4. FUNGSI TERJEMAHAN
# =====================================

def translate(text):

    text = str(text).strip().lower()

    if not text:
        return "Silakan masukkan kalimat."

    # Tokenisasi input
    sequence = tokenizer.texts_to_sequences([text])

    if not sequence or not sequence[0]:
        return "Kata tidak ditemukan dalam dataset."

    padded = pad_sequences(
        sequence,
        maxlen=max_input_length,
        padding="post",
        truncating="post"
    )

    # Mengambil context dari encoder
    state = encoder_model.predict(
        padded.astype(np.float32),
        verbose=0
    )

    # Token khusus
    start_token = tokenizer.word_index.get("startseq")
    end_token = tokenizer.word_index.get("endseq")

    if start_token is None or end_token is None:
        return "Token khusus tidak ditemukan."

    # Memulai proses decoder
    current_sequence = [start_token]

    result_words = []

    # =================================
    # 5. DECODER AUTOREGRESSIVE
    # =================================

    for _ in range(max_target_length):

        decoder_input = np.array(
            [current_sequence],
            dtype=np.int32
        )

        # Embedding seluruh token sebelumnya
        embedded = decoder_embedding_layer(
            decoder_input
        )

        # Mengulang context sesuai panjang sequence
        context = tf.repeat(
            state[:, tf.newaxis, :],
            repeats=len(current_sequence),
            axis=1
        )

        # Menggabungkan embedding dan context
        combined = Concatenate(axis=-1)([
            embedded,
            context
        ])

        # Memproses seluruh urutan token
        decoder_output = decoder_rnn_layer(
            combined
        )

        # Prediksi kata berikutnya
        prediction = output_layer(
            decoder_output
        )

        predicted_id = int(
            np.argmax(
                prediction[0, -1, :].numpy()
            )
        )

        # Berhenti jika menemukan endseq
        if predicted_id == end_token or predicted_id == 0:
            break

        word = tokenizer.index_word.get(predicted_id)

        if word is None:
            break

        result_words.append(word)

        # Memasukkan hasil prediksi ke urutan berikutnya
        current_sequence.append(predicted_id)

    # =================================
    # 6. HASIL TERJEMAHAN
    # =================================

    if not result_words:
        return "Terjemahan belum dapat ditemukan."

    return " ".join(result_words)
