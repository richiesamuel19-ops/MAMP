import google.generativeai as genai

#ambil model
model = genai.GenerativeModel("gemini-3-flash-preview")
genai.configure(api_key="AIzaSyCCYNKqt3OAvpFnRAuwf0lhkzINTlVG_Io")

#pertanyaan
ask = input("amau tanya apa?")

#mengolah dari pertanyaan
response = model.generate_content(ask)

#Output
print(response.text)