from flask import Flask, request, jsonify
app = Flask(__name__)
@app.route("/makanan", methods=["POST"])
def mirip():
        haland = request.json
        konvert={
        "0": 0.0,
        "1": 0.2,
        "2": 0.4,
        "3": 0.6,
        "4": 0.8,
        "5": 1.0
    }
        rules = {

        "Gulai Ikan Patin": {
            # Ikan patin + kuah kuning kental dari santan & rempah
            # (lengkuas, kunyit, serai, asam kandis)
            "suka_ikan"        : 1.0,
            "suka_gurih"       : 0.9,
            "suka_berkuah"     : 0.9,
            "suka_pedas"       : 0.6,
            "suka_makanan_berat": 0.8
        },

        "Gulai Belacan": {
            # Udang galah + santan kental + terasi + kemiri + lada + asam jawa
            "suka_udang"       : 1.0,
            "suka_gurih"       : 0.9,
            "suka_pedas"       : 0.8,
            "suka_berkuah"     : 0.8,
            "suka_makanan_berat": 0.7
        },

        "Asam Pedas Ikan": {
            # Ikan sungai (baung/patin/selais) + kuah asam pedas
            # hidangan berkelas untuk acara resmi
            "suka_ikan"        : 1.0,
            "suka_asam"        : 0.9,
            "suka_pedas"       : 0.9,
            "suka_berkuah"     : 0.7,
            "acara_formal"     : 0.6
        },

        "Lakse Kuah": {
            # Mi sagu + ikan tongkol/laut + kuah santan
            # + ketumbar, adas manis, rempah pilihan
            "berbahan_sagu"    : 0.8,
            "suka_ikan"        : 0.7,
            "suka_gurih"       : 0.9,
            "suka_berkuah"     : 1.0,
            "suka_makanan_berat": 0.8
        },

        "Mie Sagu": {
            # Mi dari tepung sagu + ikan teri goreng
            # + tauge + sambal pedas
            "berbahan_sagu"    : 1.0,
            "suka_pedas"       : 0.7,
            "suka_gurih"       : 0.7,
            "suka_makanan_berat": 0.8
        },

        "Roti Jala": {
            # Adonan tipis berpola jaring + disajikan
            # dengan kuah kari ayam atau kuah santan durian
            "suka_gurih"       : 0.8,
            "suka_berkuah"     : 0.9,
            "suka_manis"       : 0.5,
            "acara_formal"     : 0.5,
            "suka_makanan_berat": 0.7
        },

        "Bolu Kemojo": {
            # Kue bolu cetakan bunga + aroma pandan
            # + varian durian, jagung, coklat
            # dulunya untuk raja & bangsawan
            "suka_manis"       : 1.0,
            "suka_kue"         : 1.0,
            "acara_formal"     : 0.7,
            "suka_gurih"       : 0.2
        },

        "Lopek Bugi": {
            # Tepung ketan + kelapa parut + gula merah
            # dibungkus daun pisang + dikukus
            "suka_manis"       : 0.9,
            "suka_kue"         : 1.0,
            "berbahan_sagu"    : 0.4,
            "acara_formal"     : 0.6
        },

        "Kue Bangkit": {
            # Tepung sagu + santan, tekstur renyah
            # meleleh di mulut, populer saat Lebaran
            "suka_manis"       : 0.8,
            "suka_kue"         : 1.0,
            "berbahan_sagu"    : 0.9,
            "acara_formal"     : 0.5
        },

        "Sup Tunjang": {
            # Kaldu tulang kaki sapi + daging empuk
            # + sumsum, kuah gurih khas
            "suka_gurih"       : 1.0,
            "suka_berkuah"     : 1.0,
            "suka_makanan_berat": 0.9,
            "suka_pedas"       : 0.3
        },
    }
        simpan={}
        for l,m in rules.items():
            hasil=[]
            for gok,yok in m.items():
                if gok in haland:
                    ron = haland[gok]*yok
                    hasil.append(ron)
            nilaimin = min(hasil)
            simpan[l] = nilaimin

        final=[]
        for gans,yang in simpan.items():
            final.append([gans,yang])
        final.sort(key=lambda x: x[1] ,reverse=True)
        
        return jsonify({
        "makanan":final[0][0]
    
    })


if __name__ == "__main__":
   app.run(port=5020, debug=True)