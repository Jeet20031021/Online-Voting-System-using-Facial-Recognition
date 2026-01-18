import face_recognition
import dlib
import sys
import json

# Command line argument
arg1 = sys.argv[1]
arg2 = sys.argv[2]

# Read two Images
img1 = face_recognition.load_image_file(arg1)
img2 = face_recognition.load_image_file(arg2)

# Check the Image 2
loc = face_recognition.face_locations(img2, model="hog")
if loc == []:
    print("No face is detected in the webcam")
elif len(loc) > 1:
    print("More than one face is detected")
elif len(loc) == 1:
    en_img1 = face_recognition.face_encodings(img1)
    en_img2 = face_recognition.face_encodings(img2, loc)[0]

    # Image Comparing
    mat = face_recognition.compare_faces(en_img1, en_img2)
    if mat[0]:
        print("match")
    else:
        print('Face not Match, Please Try Again')







